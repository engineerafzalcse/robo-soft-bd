<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('frontend/layouts/main');
    } //end

    // About Page
    public function about()
    {
        return view('frontend/pages/about');
    } //emd

    public function faq()
    {
        return view('frontend/pages/faq');
    } //end

    // Domain Hosting Page
    public function domainHosting()
    {
        return view('frontend/pages/pricing');
    }

    public function project()
    {
        return view('frontend/pages/project');
    } //end

    // Contact Page
    public function contact()
    {
        return view('frontend/pages/contact');
    } //end

    // Blog Page
    public function blog()
    {
        //
        return view('frontend/pages/blog');
    } //end
}
