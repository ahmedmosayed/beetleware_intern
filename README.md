# Smart Tasks API

Base URL: `http://localhost:8000/api`

---

## Authentication

```
POST   /register
POST   /login
GET    /me
POST   /logout
```

---

## Projects

```
GET    /v1/projects
GET    /v2/projects

POST   /v1/projects
POST   /v2/projects

GET    /v1/projects/{id}
GET    /v2/projects/{id}

PUT    /v1/projects/{id}
PUT    /v2/projects/{id}

POST   /v1/projects/{id}/archive
POST   /v2/projects/{id}/archive

DELETE /v1/projects/{id}
DELETE /v2/projects/{id}
```

---

## Tasks

```
GET    /v1/projects/{projectId}/tasks
GET    /v2/projects/{projectId}/tasks

POST   /v1/projects/{projectId}/tasks
POST   /v2/projects/{projectId}/tasks

GET    /v1/projects/{projectId}/tasks/{taskId}
GET    /v2/projects/{projectId}/tasks/{taskId}

PUT    /v1/projects/{projectId}/tasks/{taskId}
PUT    /v2/projects/{projectId}/tasks/{taskId}

POST   /v1/projects/{projectId}/tasks/{taskId}/change-status
POST   /v2/projects/{projectId}/tasks/{taskId}/change-status

DELETE /v1/projects/{projectId}/tasks/{taskId}
DELETE /v2/projects/{projectId}/tasks/{taskId}
```

---

## Comments

```
GET    /v1/projects/{projectId}/tasks/{taskId}/comments
GET    /v2/projects/{projectId}/tasks/{taskId}/comments

POST   /v1/projects/{projectId}/tasks/{taskId}/comments
POST   /v2/projects/{projectId}/tasks/{taskId}/comments

GET    /v1/projects/{projectId}/tasks/{taskId}/comments/{commentId}
GET    /v2/projects/{projectId}/tasks/{taskId}/comments/{commentId}

PUT    /v1/projects/{projectId}/tasks/{taskId}/comments/{commentId}
PUT    /v2/projects/{projectId}/tasks/{taskId}/comments/{commentId}

DELETE /v1/projects/{projectId}/tasks/{taskId}/comments/{commentId}
DELETE /v2/projects/{projectId}/tasks/{taskId}/comments/{commentId}
```

---

## Tags

```
GET    /v1/tags
GET    /v2/tags

POST   /v1/tags
POST   /v2/tags

POST   /v1/tasks/{taskId}/tags/attach
POST   /v2/tasks/{taskId}/tags/attach

POST   /v1/tasks/{taskId}/tags/{tagId}/detach
POST   /v2/tasks/{taskId}/tags/{tagId}/detach
```

---

## Postman Collection

Import: `postman/SmartTasks.postman_collection.json`

---

## Screenshots

### V1 (Spaghetti Code)

![Get All Projects](docs/screenshots/v1/get%20projects.PNG)
![Get One Project](docs/screenshots/v1/get%20one%20project.PNG)
![Create Project](docs/screenshots/v1/create%20project.PNG)
![Get All Tasks](docs/screenshots/v1/get%20all%20task.PNG)
![Create Task](docs/screenshots/v1/create%20task.PNG)
![Update Task](docs/screenshots/v1/update%20task.PNG)
![Get Comment](docs/screenshots/v1/get%20comment.PNG)
![Add Comment](docs/screenshots/v1/add%20comment.PNG)
![Add Tags](docs/screenshots/v1/add%20tags.PNG)
![Try Role](docs/screenshots/v1/try%20role.PNG)

### V2 (Clean Architecture)

![Get All Projects](docs/screenshots/v2/get%20all%20projects.PNG)
![Get Single Project](docs/screenshots/v2/get%20single%20project.PNG)
![Create Project](docs/screenshots/v2/create%20project.PNG)
![Update Project](docs/screenshots/v2/update%20project.PNG)
![Get All Tasks](docs/screenshots/v2/get%20all%20tasks.PNG)
![Get Single Task](docs/screenshots/v2/get%20single%20task.PNG)
![Create Task](docs/screenshots/v2/create%20task.PNG)
![Update Task](docs/screenshots/v2/update%20task.PNG)
![Change Status](docs/screenshots/v2/change%20status.PNG)
![Delete Task](docs/screenshots/v2/delete%20task.PNG)
![Get All Comments](docs/screenshots/v2/get%20all%20comments.PNG)
![Create Comment](docs/screenshots/v2/create%20comment.PNG)
![Get All Tags](docs/screenshots/v2/get%20all%20tags.PNG)
![Create Tag](docs/screenshots/v2/create%20tag.PNG)

---

## API Versions

**V1** - Spaghetti Code (all logic in controllers)
**V2** - Clean Architecture (Services, Repositories, DTOs)

---

## Quick Start

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Test: admin@example.com / password123
