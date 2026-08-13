# Architecture Documentation

## MVC Request Flow Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                        CLIENT (Browser)                        │
│               GET /about  →  HTML Response                     │
└──────────────────────────┬──────────────────────────────────────┘
                           │ HTTP Request
                           ▼
┌─────────────────────────────────────────────────────────────────┐
│                    PUBLIC/index.php                             │
│              Entry point for all requests                       │
└──────────────────────────┬──────────────────────────────────────┘
                           │ Bootstrap
                           ▼
┌─────────────────────────────────────────────────────────────────┐
│                    KERNEL (HTTP Kernel)                         │
│         Loads middleware, handles exceptions                    │
└──────────────────────────┬──────────────────────────────────────┘
                           │ Route matched
                           ▼
┌─────────────────────────────────────────────────────────────────┐
│                    ROUTES / web.php                             │
│  Route::get('/about', [CompanyController::class, 'about'])       │
│                    → name('about')                              │
└──────────────────────────┬──────────────────────────────────────┘
                           │ Controller method called
                           ▼
┌─────────────────────────────────────────────────────────────────┐
│                CONTROLLER / CompanyController.php               │
│  public function about() {                                      │
│      return view('pages.about');                                │
│  }                                                              │
└──────────────────────────┬──────────────────────────────────────┘
                           │ View returned
                           ▼
┌─────────────────────────────────────────────────────────────────┐
│                    VIEW (Blade Engine)                          │
│  resources/views/pages/about.blade.php                          │
│  @extends('layouts.app')                                        │
│  @section('content') ... @endsection                            │
└──────────────────────────┬──────────────────────────────────────┘
                           │ HTML rendered
                           ▼
┌─────────────────────────────────────────────────────────────────┐
│                    HTML RESPONSE back to Client                  │
└─────────────────────────────────────────────────────────────────┘
```

## Route to Controller to View Mapping

```
┌──────────────┬──────────────────────┬──────────────────────────────┐
│    URL       │  Controller Method   │  View File                   │
├──────────────┼──────────────────────┼──────────────────────────────┤
│  /           │  CompanyController   │  resources/views/pages/      │
│              │  → home()            │  → home.blade.php            │
├──────────────┼──────────────────────┼──────────────────────────────┤
│  /about      │  CompanyController   │  resources/views/pages/      │
│              │  → about()           │  → about.blade.php           │
├──────────────┼──────────────────────┼──────────────────────────────┤
│  /services   │  CompanyController   │  resources/views/pages/      │
│              │  → services()        │  → services.blade.php        │
├──────────────┼──────────────────────┼──────────────────────────────┤
│  /contact    │  CompanyController   │  resources/views/pages/      │
│              │  → contact()         │  → contact.blade.php         │
└──────────────┴──────────────────────┴──────────────────────────────┘
```

## Blade Template Inheritance

```
layouts/app.blade.php  (Master Layout)
   │
   ├── @include('components.navbar')  →  components/navbar.blade.php
   │
   ├── @yield('content')  ←  Page-specific content
   │
   ├── @include('components.footer')  →  components/footer.blade.php
   │
   └── @stack('scripts')  ←  Page-specific JavaScript

Each page uses @extends('layouts.app') and fills @section('content')
```

## Technology Stack

| Component | Technology |
|-----------|-----------|
| Backend Framework | Laravel 12 |
| Frontend | Tailwind CSS v4 |
| Build Tool | Vite |
| CSS Animations | Custom CSS + Intersection Observer API |
| Icons | Font Awesome 6 |
| Font | Inter (Google Fonts) |
| PHP Version | 8.2+ |