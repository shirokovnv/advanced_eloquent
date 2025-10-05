<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Course;
use App\Models\Instructor;
use App\Models\Lesson;
use App\Models\Organization;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\View as ViewFacade;

class DemoController extends Controller
{
    public function demoOne(): View
    {
        $courses = Course::query()
            ->with('instructors')
            ->get();

        return ViewFacade::make('demo.demo1', ['courses' => $courses]);
    }

    public function demoTwo(): View
    {
        $organizations = Organization::query()
            ->with('members')
            ->get();

        return ViewFacade::make('demo.demo2', ['organizations' => $organizations]);
    }

    public function demoThree(): View
    {
        $cities = City::query()
            ->with('coffeeShops')
            ->get();

        return ViewFacade::make('demo.demo3', ['cities' => $cities]);
    }

    public function demoFour(): View
    {
        $instructors = Instructor::query()
            ->with('letters')
            ->get();

        return ViewFacade::make('demo.demo4', ['instructors' => $instructors]);
    }

    public function demoFive(): View
    {
        $lessons = Lesson::query()
            ->with('comments')
            ->get();

        return ViewFacade::make('demo.demo5', ['lessons' => $lessons]);
    }
}
