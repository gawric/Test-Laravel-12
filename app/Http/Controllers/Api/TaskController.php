<?php

namespace App\Http\Controllers\Api;


use App\Enums\HttpStatusCodes;
use App\Enums\Messages;
use App\Events\TaskCreated;
use App\Exceptions\DatabaseException;

use App\Exceptions\GenericException;
use App\Exceptions\MediaException;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TaskFilterRequest;
use App\Http\Requests\Api\TaskStoreRequest;
use App\Services\Interface\IMediaService;
use App\Services\Interface\ITaskService;
use App\Services\MediaService;
use App\Services\TaskService;
use App\Facades\ApiResponse;


class TaskController extends Controller
{
    protected ITaskService $taskService;
    protected IMediaService $mediaService;

    public function __construct(ITaskService $taskService , IMediaService $mediaService)
    {
        $this->taskService = $taskService;
        $this->mediaService = $mediaService;
    }


    public function index(TaskFilterRequest $request)
    {
        $validated = $request->validated();

        $filters = array_filter($validated, function($value) {
            return $value !== null;
        });

        $perPage = $validated['per_page'] ?? 15;

        $tasks = $this->taskService->getFilteredTasks($filters, $perPage);

        return ApiResponse::success($tasks, Messages::TASKS_RETRIEVED_SUCCESS_FULLY->value);
    }



    public function create(TaskStoreRequest $request)
    {
        try {
            $validatedData = $request->validated();

            $mediaData = null;
            if (isset($validatedData['media'])) {
                $mediaData = $this->mediaService->processMedia($validatedData['media']);
                unset($validatedData['media']);
            }

            $task = $this->taskService->createTask($validatedData);

            if ($task == null) {
                throw new DatabaseException(Messages::TASK_FAILED_CREATE->value);
            }


            if ($mediaData) {
                $this->mediaService->attachMediaToTask($task , $mediaData);
            }


            $task->load('media');

            event(new TaskCreated($task));

            $responseData = $this->createResponseData($task);

            if ($task->media()->exists()) {
                $responseData['attachment'] = $task->getFirstMediaUrl('attachments');
            }

            return ApiResponse::success(
                $responseData,
                Messages::TASK_CREATED_SUCCESS_FULLY->value,
                HttpStatusCodes::CREATED->value
            );

        } catch (DatabaseException | MediaException | GenericException $e) {
            return $e->render();
        }
    }


    public function update(TaskStoreRequest $request, int $id)
    {
        try {

            if ($id <= 0) {
                throw new ValidationException(Messages::INVALID_TASK_ID->value);
            }
            $task = $this->taskService->getTaskById($id);

            if (!$task) {
                throw new NotFoundException(Messages::TASK_NOT_FOUND->value);
            }


            $updatedTask = $this->taskService->updateTask($id, $request->validated());

            if (!$updatedTask) {
                throw new DatabaseException(Messages::TASK_FAILED_UPDATE->value);
            }

            return ApiResponse::success(
                $updatedTask,
                Messages::TASK_UPDATE_SUCCESS_FULLY->value
            );
        } catch (ValidationException|NotFoundException|DatabaseException $e) {
            return $e->render();
        }
    }



    public function show(int $id)
    {
        try {
            if ($id <= 0) {
                throw new ValidationException(Messages::INVALID_TASK_ID->value);
            }

            $task = $this->taskService->getTaskById($id);

            if (!$task) {
                throw new NotFoundException(Messages::TASK_NOT_FOUND->value);
            }


            $task->load('media');


            $responseData = $task->toArray();


            if ($task->media->isNotEmpty()) {
                $media = $task->media->first();
                //dump($task->getAttachmentPath());
                //dump($media->getUrl());
                //dump($media->getPath());
                $responseData['attachment'] = $media->getUrl();

            }

            return ApiResponse::success(
                $responseData,
                Messages::TASK_RETRIEVED_SUCCESS_FULLY->value
            );

        } catch (ValidationException|NotFoundException $e) {
            return $e->render();
        }
    }

    public function destroy(int $id)
    {
        try {

            if ($id <= 0) {
                throw new ValidationException(Messages::INVALID_TASK_ID->value);
            }


            $task = $this->taskService->existsById($id);
            if (!$task) {
                throw new NotFoundException(Messages::TASK_NOT_FOUND->value);
            }


            $deleted = $this->taskService->deleteTask($id);
            if (!$deleted) {
                throw new DatabaseException(Messages::TASK_FAILED_CREATE->value);
            }

            return ApiResponse::success(
                null,
                Messages::TASK_DELETE_SUCCESS_FULLY->value
            );
        } catch (ValidationException|NotFoundException|DatabaseException $e) {
            return $e->render();
        }
    }

    private function createResponseData($task)
    {
        return  [
            'id' => $task->id,
            'title' => $task->title,
            'description' => $task->description,
            'status' => $task->status,
            'user_id' => $task->user_id,
            'attachment' => null,
            'created_at' => $task->created_at->toDateTimeString(),
            'updated_at' => $task->updated_at->toDateTimeString(),
        ];
    }


}
