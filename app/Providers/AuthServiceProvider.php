<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Project;
use App\Policies\ProjectPolicy;
use App\Models\Service;
use App\Policies\ServicePolicy;
use App\Models\Category;
use App\Policies\CategoryPolicy;
use App\Models\Client;
use App\Policies\ClientPolicy;
use App\Models\Image;
use App\Policies\ImagePolicy;
use App\Models\Brief;
use App\Policies\BriefPolicy;
use App\Models\Message;
use App\Policies\MessagePolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Project::class => ProjectPolicy::class,
        Service::class => ServicePolicy::class,
        Category::class => CategoryPolicy::class,
        Client::class => ClientPolicy::class,
        Image::class => ImagePolicy::class,
        Brief::class => BriefPolicy::class,
        Message::class => MessagePolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
