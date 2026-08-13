<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| CompanyController
|--------------------------------------------------------------------------
|
| This controller handles all the pages for the company profile website.
| Each method corresponds to a page route defined in routes/web.php.
| The methods simply return the appropriate Blade view from
| resources/views/pages/.
|
| In MVC architecture:
| - Model: (not used here since we have no database) handles data
| - View: Blade templates that render HTML
| - Controller: handles requests, processes data, returns views
|
*/

class CompanyController extends Controller
{
    /**
     * Home page – shows the hero banner, company intro, featured services, and CTA.
     */
    public function home()
    {
        return view('pages.home');
    }

    /**
     * About page – company history, mission, vision, core values, and team.
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Services page – lists all services offered by the company.
     */
    public function services()
    {
        return view('pages.services');
    }

    /**
     * Contact page – contact form, address, and social links.
     */
    public function contact()
    {
        return view('pages.contact');
    }
}