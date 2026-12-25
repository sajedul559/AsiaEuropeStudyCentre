<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\RoleService;
use App\Services\UserService;
use Carbon\Carbon;
use App\Models\Page;
use App\Models\NewsletterSubscriber;
class DashboardController extends Controller
{
    protected $userService;
    protected $RoleService;

    public function __construct(
        UserService $userService,
        RoleService $RoleService,
    ){
        $this->userService      = $userService;
        $this->RoleService      = $RoleService;
    }

    public function index()
    {
        setPageMeta('Dashboard');

        // Filter users with valid created_at
        $users = $this->userService->get()->filter(fn($u) => $u->created_at !== null);
        $total_role = $this->RoleService->get()->count();

        // User analytics
        $user_this_month = $users->filter(fn($u) => $u->created_at->month === now()->month)->count();
        $user_last_six_month = $users->filter(fn($u) => $u->created_at->greaterThanOrEqualTo(now()->subMonths(6)))->count();
        $user_this_year = $users->filter(fn($u) => $u->created_at->year === now()->year)->count();

        // Monthly grouping for user chart
        $user_monthly_data = $users->groupBy(fn($u) => $u->created_at->format('m'));
        $usermcount = [];
        $userArr = [];

        for ($i = 1; $i <= 12; $i++) {
            $usermcount[$i] = $user_monthly_data->has(str_pad($i, 2, '0', STR_PAD_LEFT))
                ? $user_monthly_data[str_pad($i, 2, '0', STR_PAD_LEFT)]->count()
                : 0;
            $userArr[] = $usermcount[$i];
        }

        // Newsletter subscribers analytics
        $subscribers = NewsletterSubscriber::all()->filter(fn($s) => $s->created_at !== null);
        $subscriber_this_month = $subscribers->filter(fn($s) => $s->created_at->month === now()->month)->count();
        $subscriber_last_six_month = $subscribers->filter(fn($s) => $s->created_at->greaterThanOrEqualTo(now()->subMonths(6)))->count();
        $subscriber_this_year = $subscribers->filter(fn($s) => $s->created_at->year === now()->year)->count();

        $subscriber_monthly_data = $subscribers->groupBy(fn($s) => $s->created_at->format('m'));
        $subcount = [];
        $subscriberArr = [];

        for ($i = 1; $i <= 12; $i++) {
            $subcount[$i] = $subscriber_monthly_data->has(str_pad($i, 2, '0', STR_PAD_LEFT))
                ? $subscriber_monthly_data[str_pad($i, 2, '0', STR_PAD_LEFT)]->count()
                : 0;
            $subscriberArr[] = $subcount[$i];
        }

        $pageCount = Page::where('status', Page::PUBLISH_PAGE)->count();

        $data = [
            'total_user'                => $users->count(),
            'total_role'                => $total_role,
            'user_this_month'           => $user_this_month,
            'user_last_six_month'       => $user_last_six_month,
            'user_this_year'            => $user_this_year,
            'user_monthly_analytics'    => $userArr,

            'subscribedCount'           => $subscribers->count(),
            'subscriber_this_month'     => $subscriber_this_month,
            'subscriber_last_six_month' => $subscriber_last_six_month,
            'subscriber_this_year'      => $subscriber_this_year,
            'subscriber_monthly_analytics'   => $subscriberArr,

            'pageCount'                 => $pageCount
        ];

        return view('admin.dashboard', $data);
    }

}
