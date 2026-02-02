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

---

# School Management

This repository also includes a School Management API (under `/api/v1/school`) with the following features:

- Students (CRUD, soft deletes)
- Courses (CRUD)
- Enrollments (assign/remove)
- Grades (admin CRUD, student view)
- Attendance (check-in/out, logs, filters)
- Unified API response format using `ApiResponseTrait`

**Postman Collection:** Import `postman/school.postman_collection.json` for a ready-to-use collection.

## Endpoints

```
# Auth (public)
POST   /v1/school/auth/register
POST   /v1/school/auth/login
POST   /v1/school/auth/logout   (requires auth)

# Student (student role)
GET    /v1/school/student/me
GET    /v1/school/student/courses
POST   /v1/school/student/attendance/check-in
POST   /v1/school/student/attendance/check-out
GET    /v1/school/student/attendance/history
GET    /v1/school/student/grades

# Admin (requires admin middleware)

# Students
GET    /v1/school/admin/students
GET    /v1/school/admin/students/{id}
POST   /v1/school/admin/students
PUT    /v1/school/admin/students/{id}
DELETE /v1/school/admin/students/{id}
POST   /v1/school/admin/students/{id}/restore

# Courses
GET    /v1/school/admin/courses
GET    /v1/school/admin/courses/{id}
POST   /v1/school/admin/courses
PUT    /v1/school/admin/courses/{id}
DELETE /v1/school/admin/courses/{id}

# Enrollments
POST   /v1/school/admin/enrollments
DELETE /v1/school/admin/enrollments/{id}

# Grades
GET    /v1/school/admin/grades
POST   /v1/school/admin/grades
PUT    /v1/school/admin/grades/{id}
DELETE /v1/school/admin/grades/{id}

# Attendance
GET    /v1/school/admin/attendance
GET    /v1/school/admin/attendance/student/{studentId}
```

---

## Screenshots — School 🔍

![Auth](docs/screenshots/school/auth.PNG)
![Create Student](docs/screenshots/school/create%20student.PNG)
![List Students](docs/screenshots/school/list%20student.PNG)
![Update Student](docs/screenshots/school/update%20student.PNG)
![Delete Student](docs/screenshots/school/delete%20student.PNG)
![Restore Student](docs/screenshots/school/restore%20student.PNG)

![Create Course](docs/screenshots/school/create%20course.PNG)
![List Courses](docs/screenshots/school/list%20of%20course.PNG)
![Update Course](docs/screenshots/school/update%20course.PNG)
![Enrollment](docs/screenshots/school/enrollment%20course.PNG)
![View Course Enrolled](docs/screenshots/school/view%20course%20enrolled.PNG)

![Add Grades](docs/screenshots/school/add%20grades%20to%20student.PNG)
![View Grades](docs/screenshots/school/view%20grades.PNG)
![Student Profile](docs/screenshots/school/get%20profile%20student.PNG)

---

### Seed demo data

Run these seeders to populate demo school data:

```bash
php artisan db:seed --class=\Database\Seeders\SchoolAdminSeeder
php artisan db:seed --class=\Database\Seeders\SchoolStudentSeeder
php artisan db:seed --class=\Database\Seeders\SchoolCourseSeeder
php artisan db:seed --class=\Database\Seeders\SchoolEnrollmentSeeder
php artisan db:seed --class=\Database\Seeders\SchoolGradeSeeder
php artisan db:seed --class=\Database\Seeders\SchoolAttendanceSeeder
```
