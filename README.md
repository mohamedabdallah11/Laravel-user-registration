Laravel User Registration Module
📌 Overview
This project is a User Registration Module built with Laravel, following the principles of Clean Architecture and best practices.
The module allows users to:

Register with Full Name, Email, Password + Confirmation, Phone (optional), and Profile Picture (optional)
View all users in a structured index table
Edit, update, and delete users
Display detailed user profiles

The project is structured in a clean and maintainable way, separating concerns between Controllers, Services, Repositories, Models, and Views.

⚙️ Setup Instructions
1. Clone the Repository
bashgit clone https://github.com/mohamedabdallah11/Laravel-user-registration
cd user-registration-module
2. Install Dependencies
bashcomposer install
3. Environment Setup
Copy the example environment file and configure database credentials:
bashcp .env.example .env
Then update the .env file with your database configuration.
4. Generate Application Key
bashphp artisan key:generate
5. Run Migrations
bashphp artisan migrate
6. Storage Link (for profile pictures)
bashphp artisan storage:link

🚀 Running the Project
Start the development server:
bashphp artisan serve
Then open your browser at:
http://127.0.0.1:8000

📂 Project Structure (Clean Architecture)
app/
├── Http/
│   ├── Controllers/           # Handle HTTP requests and responses
│   ├── Requests/              # Form Request validation classes
├── Services/                  # Business logic layer
│   └── UserService.php        # User-related business logic
├── Repositories/              # Data access layer
│   ├── Interfaces/            # Repository contracts
│   │   └── UserRepositoryInterface.php
│   └── UserRepository.php     # Eloquent implementation
├── Models/                    # Eloquent models (User)
├── Providers/
│   └── RepositoryServiceProvider.php  # Bind interfaces to implementations
resources/
├── views/                     # Blade templates (index, show, create, edit)
routes/
├── web.php                    # Application routes

🏗️ Architecture Layers
1. Controller Layer

Handles HTTP requests and responses
Delegates business logic to the Service Layer
Returns views or JSON responses

2. Service Layer

Contains all business logic
Coordinates between controllers and repositories
Handles data transformation and complex operations
Example: UserService handles user registration, profile updates, etc.

3. Repository Layer

Abstracts data access logic
Implements the Repository Pattern with Interfaces
Provides a clean API for database operations
Interface: UserRepositoryInterface - Defines the contract
Implementation: UserRepository - Eloquent-based implementation

4. Model Layer

Eloquent models representing database tables
Contains relationships and attribute casting
No business logic (only data representation)

5. Request Layer

Form Request classes for validation
Keeps controllers clean
Centralizes validation rules

6. View Layer

Blade templates for UI rendering
Separated from business logic


🔄 Data Flow
Request → Controller → Service → Repository → Model → Database
                ↓
             Response
Example Flow:

User submits registration form
Controller receives request
Form Request validates input
Controller calls Service method
Service processes business logic
Service calls Repository to persist data
Repository interacts with Model and Database
Response flows back through the layers


✅ Features
Core Functionality

✅ User registration with comprehensive validation
✅ Profile picture upload and storage management
✅ Full CRUD operations (Create, Read, Update, Delete)
✅ User listing with structured data tables
✅ Detailed user profile views

Architecture Benefits

✅ Separation of Concerns - Each layer has a single responsibility
✅ Dependency Injection - Services and repositories injected via constructor
✅ Interface-based Design - Easy to swap implementations
✅ Testability - Each layer can be unit tested independently
✅ Maintainability - Changes isolated to specific layers
✅ Scalability - Easy to extend with new features


🎯 Design Patterns Used

Repository Pattern - Abstracts data layer
Service Layer Pattern - Encapsulates business logic
Dependency Injection - Promotes loose coupling
Interface Segregation - Defines clear contracts


👤 Author
Developed by Mohamed Abdallah as part of an evaluation task.
