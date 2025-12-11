
# Тестовое задание: Laravel, Spatie Media-Library & Eloquent

## Тесты
```
 PASS  Tests\Feature\TaskApiTest
 ✓ it can auth user and create task            
 ✓ it can retrieve a single task                
 ✓ it can update a task                         
 ✓ it returns 404 when updating nonexistent task
 ✓ it can delete a task                        
 ✓ it returns 404 when deleting nonexistent task
 ✓ it validates task id on delete               

  PASS  Tests\Feature\TaskFiltersApiTest
 ✓ it can retrieve tasks list                 
 ✓ it can filter tasks by status                
 ✓ it can filter tasks by user id              
 ✓ it can filter tasks by completion date       
 ✓ it can filter tasks by multiple parameters  
 ✓ it validates filter parameters              
 ✓ it requires authentication to retrieve tasks

  PASS  Tests\Feature\TaskMediaApiTest
 ✓ it can create task with image attachment     
 ✓ it can download task attachment fake         

  PASS  Tests\Feature\TokenAuthenticationTest
 ✓ it can obtain api token and access protected route
 ✓ it denies access with invalid token          

 Tests:    18 passed (143 assertions)
```

## Описание
Это тестовое задание демонстрирует хорошо структурированное Laravel приложение, которое использует Spatie Media-Library пакет и Eloquent ORM. Проект демонстрирует лучшие практики в архитектуре программного обеспечения, включая Repository pattern, interfaces, facades, custom exceptions и listener pattern для уведомлений.

## Архитектура

### Repository Pattern
- Реализован BaseRepository как основа для всех остальных репозиториев
- Предоставляет базовый набор функций для доступа к данным
- Обеспечивает единые шаблоны доступа к данным во всем приложении

### Interfaces
- Использованы интерфейсы для разделения API
- Упрощает создание моков для тестирования
- Повышает гибкость и поддерживаемость кода

### Facades
- Созданы кастомные фасады для быстрого доступа к формированию JSON объектов
- Упрощает процесс генерации JSON ответов
- Предоставляет чистый и выразительный API для обработки ответов

### Custom Exceptions
- Реализованы кастомные исключения для критической обработки ошибок
- Централизованное управление ошибками для лучшего контроля
- Улучшенные возможности отладки

### Enumerations
- Централизованные коды ошибок и сообщения в dedicated enums
- Последовательная обработка ошибок в приложении
- Простое обслуживание и обновление сообщений об ошибках

### Listener Pattern
- Реализован listener pattern для уведомлений
- Разделение различных частей приложения
- Снижение зависимости между разными механизмами
- Обеспечивает лучшую разделение ответственности

### Testing
- Включены comprehensive feature tests
- Обеспечивает целостность кода после рефакторинга и изменений
- Позволяет быструю валидацию модификаций

## Используемые технологии
- Laravel
- Spatie Media-Library
- Eloquent ORM
- PHP