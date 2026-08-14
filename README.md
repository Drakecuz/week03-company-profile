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

### Why Laravel Uses MVC

Laravel uses the MVC (Model-View-Controller) architecture to keep different parts of an application organized. Each part has its own responsibility: Models handle data, Views handle what the user sees, and Controllers handle the application's logic and connect the Models and Views. This makes Laravel applications easier to develop and manage.

### Advantages of MVC in Software Development

**Better organization** – Separates the application's data, design, and logic.

**Easier to maintain** – Changes in one part of the application are less likely to affect the others.

**Code reuse** – Developers can reuse models, controllers, and views when needed.

**Easier teamwork** – Different developers can work on different parts of the application at the same time.

**Easier debugging** – Since the code is separated into different sections, it is easier to find and fix problems.

**Scalable** – The structure makes it easier to add new features as the application grows.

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

---

## Laravel Routing

![Routeweb](screenshots/routesweb.png.png)

**What is Routing?**

Routing in Laravel is the process of connecting a URL to a specific action or page. It tells Laravel what to do when a user visits a certain address. For example, a route can direct /home to the home() method in a controller.

**Named Routes**

Named routes allow you to give a route a specific name so you can easily refer to it elsewhere in the application. Instead of repeatedly typing the URL, you can use the route's name when creating links or redirects.

**GET Requests**

A GET request is used when a user wants to retrieve or view information from a website. In Laravel, Route::get() is commonly used for pages such as the homepage, about page, or contact page.

### Route Definitions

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

![Controllers](screenshots/Controllers.png.png)

**Purpose of Controllers**

Controllers are used to handle what happens when a user interacts with a Laravel website. They receive the request from a route, process what is needed, and then return the correct page or response. For example, the CompanyController can tell Laravel which page to show when a user visits a certain URL.

**Benefits of Controllers**

**Keeps the code organized** – It separates the application logic from the page design.

**Makes the project easier to understand** – Related functions can be grouped together in one controller.

**Saves time** – Instead of writing the same logic repeatedly, controller methods can be reused.

**Connects different parts of Laravel** – Controllers can work with routes, models, and views.

**Makes changes easier** – If you need to change how a page works, you can usually update the controller without changing the entire webpage.

### Controller Methods

- **`CompanyController extends Controller`** – Inherits from Laravel's base Controller class, gaining access to helper methods
- **`public function home()`** – Each method is called when its corresponding route is matched
- **`return view('pages.home')`** – Returns a Blade view. The dot notation `pages.home` maps to `resources/views/pages/home.blade.php`
- **Each method returns a view** – The controller's only job is to return the appropriate view. In a real application, controllers would also fetch data from Models before passing it to views.

---

## Blade Templating Engine

**Blade Layouts**

Blade layouts are reusable templates that provide the common structure of multiple pages. For example, a layout can contain the navigation bar, footer, CSS, and the main content area. Other pages can then use this layout instead of repeating the same HTML code.

**Blade Components**

Blade components are reusable parts of a webpage, such as a navigation bar, button, card, or footer. They help keep the code organized because you can create the component once and use it on different pages.

**@extends** is used when a Blade page wants to use an existing layout.

**@section** is used to provide content for a section defined in the layout.

**@yield** creates a placeholder in the layout where content from a child Blade page can be inserted.

**@include** is used to insert another Blade file into the current page. It is useful for reusable sections such as a navbar or footer.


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
![Layout](screenshots/layout.png.png)
![Layout](screenshots/layout2.png.png)
![Layout](screenshots/layout3.png.png)

---

## Laravel Folder Structure

**Purpose of the Laravel Folders**

`app/` – Contains the main application code. This is where you usually find Controllers, Models, and other classes that handle the application's logic.

`routes/` – Contains the application's route definitions. It tells Laravel what should happen when a user visits a specific URL, such as /, /about, or /contact.

`resources/` – Contains files used to build the application's user interface, such as Blade views, CSS, and JavaScript source files. Blade pages are commonly stored in resources/views/.

`public/` – Contains files that can be directly accessed by visitors' browsers, such as images, compiled CSS/JavaScript, and other public assets. This is also where Laravel's index.php entry point is located.

`bootstrap/` – Contains files that help initialize and start the Laravel application. It also contains cached framework files generated by Laravel.

`config/` – Contains the application's configuration files. These control settings for things such as the database, mail, application environment, and other Laravel services.

---

## Screenshots

Screenshots are stored in the `screenshots/` folder. The following pages and components are documented:

| Screenshot | Description |
|------------|-------------|
| `home.png.png` | Home page with hero banner |
| `home2.png.png` | Home page about us |
| `home3.png.png` | Home page what we do |
| `home4.png.png` | Home page ready to build something great? |    
| `about.png.png` | About page our story |
| `about2.png.png` | About page our history |
| `about3.png.png` | About page our mission, vision and core values |
| `about4.png.png` | About page our team |
| `about5.png.png` | About page want to be part our story? |
| `services.png.png` | Services page our services |
| `services2.png.png` | Services page with 4 services|
| `services3.png.png` | Services page with 2 services |
| `services4.png.png` | Services page our process |
| `services5.png.png` | Services page not sure which service you need? |
| `contact.png.png` | Contact page get in touch |
| `contact2.png.png` | Contact page send us a message |
| `contact3.png.png` | Contact page find us here |
| `contact4.png.png` | Contact page FAQ |
| `navbar.png.png` | Navigation bar |
| `footer.png.png` | Footer component |
| `routes.png.png` | Route definitions |
| `controller.png.png` | CompanyController |
| `layout.png.png` | Blade layout structure |
| `layout2.png.png` | Blade layout structure 2 |
| `layout3.png.png` | Blade layout structure 3 |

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

## Architecture Diagram

![ArchitecturedDiagram](screenshots/architecturediagram.png.png)

## Linkedin Post Published
https://www.linkedin.com/feed/update/urn:li:share:7493721586693230592/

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
