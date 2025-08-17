# Service Booking API

This project provides a RESTful API for managing **services, bookings, and users**.  
It supports both **customers** and **admins** with different levels of access.  
The API is documented with **OpenAPI 3.0** and secured with **Laravel Sanctum**.

---

## Features
- **Authentication**
    - Register as a customer(default user) or admin
    - Login & receive an auth token
    - Logout & revoke token
- **Services**
    - List all services
    - Admins can create, update, and delete services
- **Bookings**
    - Customers can create bookings and view their own
    - Admins can view all bookings
- **Users**
    - Admins can list all users
    - Admins can update user roles (set admin / customer)

---

## Tech Stack
- **Backend**: Laravel (PHP 8.2+)
- **Database**: SQLite (default) or MySQL/PostgreSQL
- **Authentication**: Laravel Sanctum
- **API Spec**: OpenAPI 3.0 (Swagger format)

---

## Getting Started

### Prerequisites
- PHP >= 8.2
- Composer
- SQLite (default) OR MySQL/PostgreSQL

### Installation
1. Clone the repository:
   ```bash
   git clone https://github.com/devanamul/service-booking.git
   cd service-booking
   ```

2. Install dependencies:
   ```bash
   composer install
   ```

3. Copy environment file:
   ```bash
   cp .env.example .env
   ```

4. Configure the database in `.env`  
   By default, SQLite is used. Create the SQLite file:
   ```bash
   touch database/database.sqlite
   ```

   > If you prefer MySQL/PostgreSQL, update the `.env` accordingly.

5. Run migrations:
   ```bash
   php artisan migrate
   ```

6. Start the server:
   ```bash
   php artisan serve
   ```
   API will be available at:  
   👉 `http://127.0.0.1:8000`

---

## Authentication
This API uses **Bearer Token Authentication** with Laravel Sanctum.  
After login, include the token in the `Authorization` header for protected routes:

```http
Authorization: Bearer <your_token_here>
```

---

## API Endpoints

### Auth
- `POST /api/register` → Register a new user
- `POST /api/login` → Login and get token
- `POST /api/logout` → Logout user

### Services
- `GET /api/services` → List all services
- `POST /api/services` → Create service (Admin only)
- `PUT /api/services/{id}` → Update service (Admin only)
- `DELETE /api/services/{id}` → Delete service (Admin only)

### Bookings
- `GET /api/bookings` → Get logged-in user’s bookings
- `POST /api/bookings` → Create booking
- `GET /api/admin/bookings` → Admin: get all bookings

### Users
- `GET /api/users` → Admin: list all users
- `PATCH /api/users/{user}/status` → Admin: update user role (is_admin)

---

## Testing the API

### Using Postman
1. Import the provided **OpenAPI JSON file** (`openapi.json`).
2. Set environment variable:
   ```
   base_url = http://127.0.0.1:8000
   ```
3. Register → Login → Copy token.
4. Set token in Postman → `Authorization: Bearer <token>`.
5. Test all endpoints.


### Using Swagger Documentation
This project comes with an **interactive API documentation page** powered by Swagger UI.

1. Start the Laravel server:
   ```bash
   php artisan serve
   ```

2. Open your browser and go to:
   ```
   http://127.0.0.1:8000/api/documentation
   ```

3. You’ll see an interactive Swagger UI page where you can:
    - Browse all available endpoints
    - View request/response schemas
    - Try endpoints directly from the browser (requires a valid Bearer token for protected routes)

4. For authenticated routes:
    - Click **Authorize** ( look like 🔓) in Swagger UI
    - Enter your token:
      ```
      Bearer <your_token_here>
      ```
    - Now you can test protected APIs (Bookings, Services, Users) directly from Swagger.

