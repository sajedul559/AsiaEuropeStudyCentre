<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontendController extends Controller
{
    //
    public function index()
    {
        setPageMeta('Home');
        return view('front.pages.index');
    }
    public function about()
    {
        setPageMeta('About Us');
        return view('front.pages.about');
    }
    public function contact()
    {
        setPageMeta('Contact Us');
        return view('front.pages.contact');
    }
    public function service()
    {
        setPageMeta('Our Services');
        return view('front.pages.services');
    }
    public function destinations()
    {
        setPageMeta('Study in Malaysia');
        return view('front.pages.destinations');
    }
    public function planning()
    {
        setPageMeta('Malaysia Study Planning');
        return view('front.pages.planning');
    }
}