# Mini Project 02: Company Profile Website

## Project Title
**NexusTech Solutions – Company Profile Website**

A responsive multi-page company profile website built using Laravel's MVC architecture. This project demonstrates proper routing, controller logic, reusable Blade templates, and responsive design.

---

## Table of Contents

1. [Project Introduction](#project-introduction)
2. [Objectives](#objectives)
3. [MVC Architecture](#mvc-architecture)
4. [Laravel Routing](#laravel-routing)
5. [Controllers](#controllers)
6. [Blade Templating Engine](#blade-templating-engine)
7. [Folder Structure](#folder-structure)
8. [Screenshots](#screenshots)
9. [Problems Encountered](#problems-encountered)
10. [Solutions](#solutions)
11. [Reflection](#reflection)
12. [References](#references)

---

## Project Introduction

NexusTech Solutions is a fictional technology company that provides digital transformation services including web development, mobile applications, UI/UX design, cloud solutions, cybersecurity, and IT consulting.

This project serves as a **Company Profile Website** — a common entry-level project for junior Laravel developers. It demonstrates the developer's understanding of the Model-View-Controller architecture, URL routing, controllers, reusable layouts, and template rendering.

The website consists of four pages:
- **Home** – Hero banner, company introduction, featured services, call-to-action
- **About** – Company history, mission, vision, core values, team introduction
- **Services** – Six service offerings with detailed descriptions
- **Contact** – Contact form, company information, embedded Google Map, FAQ

---

## Objectives

Upon completion of this activity, students will:

1. Understand Laravel's Request Lifecycle
2. Create multiple application routes
3. Build reusable Blade layouts
4. Connect routes to controllers
5. Understand separation of concerns using MVC
6. Publish a professional GitHub repository
7. Continue building their professional software portfolio

---

## MVC Architecture

### What is MVC?

MVC (Model-View-Controller) is a software architectural pattern that separates an application into three main logical components:

- **Model** – Manages data and business logic (interacts with the database)
- **View** – Handles the presentation layer (what the user sees)
- **Controller** – Acts as an intermediary between Model and View (handles requests, processes data, returns responses)

### Request Flow Diagram

```
Client (Browser)
      │
      ▼
    Route (web.php)
      │
      ▼
CompanyController
      │
      ▼
  Blade View
      │
      ▼
  HTML Response
      │
      ▼
Client (Browser)
```

### How the Request Lifecycle Works in Laravel

1. A user visits a URL in their browser (e.g., `/about`)
2. The browser sends an HTTP GET request to the Laravel application
3. Laravel's routing system (`routes/web.php`) matches the URL to a route definition
4. The route directs the request to the appropriate controller method (`CompanyController::about`)
5. The controller method processes the request (if needed, fetches data from a Model) and returns a View
6. Laravel's Blade engine renders the view into HTML
7. The HTML response is sent back to the browser
8. The browser renders the page for the user

### Why Separation of Concerns Matters

Separation of concerns keeps each layer of the application focused on a single responsibility:

- **Routes** define the URL structure — they don't contain business logic
- **Controllers** handle request logic — they don't contain HTML
- **Views** handle presentation — they don't contain database queries
- **Models** handle data — they don't know about HTTP requests

This separation makes applications:
- **Easier to maintain** — changes in one layer don't affect others
- **Easier to test** — each component can be tested independently
- **More scalable** — multiple developers can work on different layers simultaneously
- **More reusable** — views and controllers can be reused across different parts of the application

---

## Laravel Routing

### File: `routes/web.php`

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;

Route::get('/', [CompanyController::class, 'home'])->name('home');
Route::get('/about', [CompanyController::class, 'about'])->name('about');
Route::get('/services', [CompanyController::class, 'services'])->name('services');
Route::get('/contact', [CompanyController::class, 'contact'])->name('contact');
```

### Explanation

- **`Route::get()`** – Defines a route that responds to HTTP GET requests
- **First argument** (`'/'`, `'/about'`, etc.) – The URL path the route matches
- **Second argument** (`[CompanyController::class, 'home']`) – An array specifying the controller class and method to call when the route is matched
- **`->name('home')`** – Assigns a named route, allowing us to reference it in Blade templates using `route('home')`

### Route Table

| HTTP Method | URL Path | Controller Method | Route Name | Description |
|-------------|----------|-------------------|------------|-------------|
| GET | `/` | `home()` | `home` | Home page |
| GET | `/about` | `about()` | `about` | About page |
| GET | `/services` | `services()` | `services` | Services page |
| GET | `/contact` | `contact()` | `contact` | Contact page |

---

## Controllers

### File: `app/Http/Controllers/CompanyController.php`

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        return view('pages.services');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
```

### Explanation

- **`CompanyController extends Controller`** – Inherits from Laravel's base Controller class, gaining access to helper methods
- **`public function home()`** – Each method is called when its corresponding route is matched
- **`return view('pages.home')`** – Returns a Blade view. The dot notation `pages.home` maps to `resources/views/pages/home.blade.php`
- **Each method returns a view** – The controller's only job is to return the appropriate view. In a real application, controllers would also fetch data from Models before passing it to views.

---

## Blade Templating Engine

### Master Layout: `resources/views/layouts/app.blade.php`

The master layout defines the overall HTML structure that all pages share:

```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'NexusTech Solutions')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('components.navbar')
    <main>
        @yield('content')
    </main>
    @include('components.footer')
</body>
</html>
```

### Key Blade Directives Used

| Directive | Purpose |
|-----------|---------|
| `@extends('layouts.app')` | Tells a page to inherit from the master layout |
| `@section('title', '...')` | Defines content for a named section (title) |
| `@section('content')` / `@endsection` | Defines the main content block |
| `@yield('content')` | Outputs the content from a child section |
| `@include('components.navbar')` | Includes a reusable component |
| `{{ $variable }}` | Echoes escaped data |
| `@if / @endif` | Conditional rendering |
| `@foreach / @endforeach` | Looping |

### Why Reusable Layouts?

- **DRY Principle** – Don't Repeat Yourself. Navigation and footer code exist in one place
- **Consistency** – Every page automatically gets the same navigation, footer, and styling
- **Maintainability** – Changing the navbar in one file updates it across all pages

---

## Folder Structure

```
week03-company-profile/
├── app/
│   └── Http/
│       └── Controllers/
│           └── CompanyController.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── components/
│       │   ├── navbar.blade.php
│       │   └── footer.blade.php
│       └── pages/
│           ├── home.blade.php
│           ├── about.blade.php
│           ├── services.blade.php
│           └── contact.blade.php
├── routes/
│   └── web.php
├── public/
│   └── build/          # Compiled assets (Vite)
├── screenshots/
├── documentation/
├── README.md
└── ... (other Laravel boilerplate files)
```

---

## Screenshots

Screenshots are stored in the `screenshots/` folder. The following pages and components are documented:

| Screenshot | Description |
|------------|-------------|
| `home.png` | Home page with hero banner |
| `about.png` | About page with history and team |
| `services.png` | Services page with 6 service cards |
| `contact.png` | Contact page with form and map |
| `navbar.png` | Navigation bar |
| `footer.png` | Footer component |
| `routes.png` | Route definitions in web.php |
| `controller.png` | CompanyController |
| `layout.png` | Blade layout structure |

---

## Problems Encountered

### 1. Route Not Found (404 Error)

When first accessing `/about`, `/services`, or `/contact`, the application returned a 404 error. This was because the default Laravel installation only has a welcome route, and I had not yet defined the company routes.

**Solution:** Added the four GET routes in `routes/web.php` pointing to `CompanyController` methods. Using `php artisan route:list` helped verify the routes were registered correctly.

### 2. View Not Found

Initially, I tried to return `view('pages.home')` before creating the directory or the file. Laravel threw a `View [pages.home] not found` error because the Blade file didn't exist at `resources/views/pages/home.blade.php`.

**Solution:** Created the `resources/views/pages/` directory and all four Blade template files. Laravel's view naming convention requires the file path to match the dot notation used in the `view()` helper.

### 3. Tailwind CSS Not Applying

After installing Tailwind CSS via Vite, the utility classes were not being applied to the HTML output. The issue was that the Vite build configuration was not properly set up for Tailwind CSS v4 with Laravel.

**Solution:** Verified that `@tailwindcss/vite` was installed and configured in `vite.config.js`, ensured the `@import 'tailwindcss'` directive was in `resources/css/app.css`, and ran `npm run build` to compile the assets. The `@vite()` directive in the layout header then loaded the compiled CSS.

---

## Solutions

### Summary of Challenges and Resolutions

| Problem | Root Cause | Solution |
|---------|------------|----------|
| 404 on all pages | Routes not defined | Added 4 GET routes in web.php |
| View not found | Blade file missing | Created pages/ directory with all .blade.php files |
| CSS not applied | Vite build incomplete | Ran `npm run build` to compile Tailwind CSS |
| Navbar not showing on all pages | Layout not using include | Added `@include('components.navbar')` in layout |
| Footer duplication | Code repeated in each page | Moved to components/ and included in layout |

---

## Reflection

This project was my first real implementation of Laravel's MVC architecture, and it fundamentally changed how I think about web application development. Before this project, I had built simple websites with scattered PHP files where HTML, SQL queries, and business logic were all mixed together. Working with Laravel's structured approach felt like switching from a messy workshop to a well-organized toolbox.

**What I Learned About MVC**

The Model-View-Controller pattern is not just about organizing files — it's a mental model for thinking about application architecture. Routes are the map of the application, defining every entry point. Controllers are the gatekeepers, deciding what data to gather and which view to render. Views are the face of the application, presenting data beautifully without worrying about where it came from. In this project, I didn't use Models since there was no database, but I can see how they would fit into the pattern — handling data retrieval, validation, and business rules independently.

**Why Separation of Concerns Matters**

The most practical lesson I learned was about maintainability. When I needed to change the navigation bar, I edited one file (`components/navbar.blade.php`) and every page updated automatically. If I had been duplicating the navbar code across four pages, I would have had to make the same change four times — and risk missing one. This separation also makes debugging easier. When a page looks wrong, I know where to look: the route, the controller, or the view. Each layer has a clear responsibility.

**How Routes, Controllers, and Views Work Together**

The request lifecycle is elegant in its simplicity. A user clicks a link, the browser sends a GET request, Laravel's router matches it to the right controller method, the controller returns a view, and the Blade engine renders it as HTML. I found Laravel's naming conventions intuitive — the route name, controller method, and view file all follow a predictable pattern that makes the code self-documenting.

**Applying This to Enterprise Systems**

The same MVC architecture that powers this four-page company profile website is the foundation of enterprise applications serving millions of users. In larger systems, Models would connect to databases, Eloquent ORM would handle complex relationships, middleware would manage authentication, and service classes would encapsulate business logic. The controller would still do what it does here — receive requests, coordinate with other components, and return responses. This scalability is what makes Laravel a serious choice for enterprise development.

Moving forward, I feel confident building more complex Laravel applications. The MVC pattern is no longer an abstract concept — it's a practical tool I've used and understood through real code.

---

## References

- Laravel Documentation. (n.d.). *Routing*. https://laravel.com/docs/routing
- Laravel Documentation. (n.d.). *Controllers*. https://laravel.com/docs/controllers
- Laravel Documentation. (n.d.). *Blade Templates*. https://laravel.com/docs/blade
- Laravel Documentation. (n.d.). *Request Lifecycle*. https://laravel.com/docs/lifecycle
- PHP Documentation. (n.d.). *PHP Manual*. https://www.php.net/docs.php
- MDN Web Docs. (n.d.). *HTML, CSS, and JavaScript Reference*. https://developer.mozilla.org/
- Tailwind CSS Documentation. (n.d.). *Utility-First CSS Framework*. https://tailwindcss.com/docs
- Font Awesome. (n.d.). *Icon Library*. https://fontawesome.com/
- Google Fonts. (n.d.). *Inter Font Family*. https://fonts.google.com/specimen/Inter