# Professional Laravel Development Standards

هذا المشروع يتبع أفضل الممارسات الاحترافية في تطوير تطبيقات Laravel.

## 🏗️ معايير البنية

### 1. Resource Controllers (RESTful)
تم تطبيق نمط Resource Controllers على جميع الموارد:
- **Projects** - `Route::resource('projects', ProjectsController::class)`
- **Services** - `Route::resource('services', ServicesController::class)`
- **Categories** - `Route::resource('categories', CategoriesController::class)`
- **Clients** - `Route::resource('clients', ClientController::class)`
- **Images** - `Route::resource('projects.images', ImageController::class)` (nested)
- **Briefs** - `Route::resource('briefs', BriefController::class)`
- **Messages** - `Route::resource('messages', MessageController::class)`

الفوائد:
- معايير URL موحّدة وسهلة التذكر
- فصل واضح بين الـactions (index, create, store, show, edit, update, destroy)
- سهولة الصيانة والتطوير

### 2. Form Requests (التحقق من البيانات)
تم إنشاء `FormRequest` classes منفصلة لكل عملية:

#### Projects
- `StoreProjectRequest` - التحقق عند الإنشاء
- `UpdateProjectRequest` - التحقق عند التعديل

#### Services
- `StoreServiceRequest` - التحقق عند الإنشاء
- `UpdateServiceRequest` - التحقق عند التعديل

#### Categories
- `StoreCategoryRequest` - التحقق عند الإنشاء
- `UpdateCategoryRequest` - التحقق عند التعديل

#### Clients
- `StoreClientRequest` - التحقق عند الإنشاء

#### Images
- `StoreImageRequest` - التحقق عند تحميل الصور

#### Briefs
- `StoreBriefRequest` (API) - التحقق عند الإنشاء عبر الـ API
- `DeleteBriefsRequest` - التحقق عند الحذف بالجملة

#### Messages
- `StoreMessageRequest` (API) - التحقق عند الإرسال عبر الـ API
- `DeleteMessagesRequest` - التحقق عند الحذف بالجملة

الفوائد:
- فصل منطق التحقق عن الـController
- إمكانية إعادة الاستخدام
- سهولة القراءة والصيانة
- عرض أخطاء التحقق تلقائياً في الـViews

### 3. Policies (التحكم بالوصول)
تم إنشاء Policy لكل مورس يحدد من يمكنه تنفيذ الـ actions:

```php
// مثال: ProjectPolicy
public function view(?User $user, Project $project): bool
public function create(User $user): bool
public function delete(User $user, Project $project): bool
```

الاستخدام في الـControllers:
```php
$this->authorizeResource(Project::class, 'project');
// أو
$this->authorize('delete', $project);
```

الفوائد:
- تحكم مركزي بالصلاحيات
- أمان أعلى
- فصل واضح لـ authorization logic

### 4. Route Model Binding
استخدام route model binding لـ auto-injection في الـControllers:

```php
// الـRoute
Route::resource('projects', ProjectsController::class);

// الـController
public function show(Project $project) {
    return view('projects.show', compact('project'));
}
```

الفوائد:
- إزالة الحاجة لـ `Project::find($id)`
- تلقائياً ترجع 404 إذا لم يوجد المورد
- كود أنظف وأسهل قراءة

### 5. Storage Facade
استخدام `Storage` بدلاً من `move()` أو `file_exists()`:

```php
// قديم
$file->move(public_path('clients'), $filename);

// احترافي
$path = $file->store('images', 'public');

// حذف
Storage::disk('public')->delete($path);
```

الفوائد:
- توحيد طريقة التعامل مع الملفات
- سهولة تغيير مسار التخزين
- دعم أنواع storage مختلفة (S3, etc)

## 📋 مثال عملي: إنشاء مورد جديد

إذا أردت إضافة مورس جديد (مثلاً `Tags`):

### 1. إنشاء الـ Model
```bash
php artisan make:model Tag -m
```

### 2. إنشاء الـ Policy
```bash
php artisan make:policy TagPolicy
```

### 3. تسجيل الـ Policy
في `app/Providers/AuthServiceProvider.php`:
```php
protected $policies = [
    Tag::class => TagPolicy::class,
];
```

### 4. إنشاء FormRequests
```bash
php artisan make:request StoreTagRequest
php artisan make:request UpdateTagRequest
```

### 5. إنشاء الـ Controller
```bash
php artisan make:controller TagController --model=Tag --resource
```

ثم في الـ Controller:
```php
class TagController extends Controller {
    public function __construct() {
        $this->authorizeResource(Tag::class, 'tag');
    }
    
    public function store(StoreTagRequest $request) {
        Tag::create($request->validated());
        return redirect()->route('tags.index');
    }
}
```

### 6. إنشاء الـ Routes
في `routes/web.php`:
```php
Route::resource('tags', TagController::class);
```

### 7. إنشاء الـ Views
مع استخدام `@error()` وعرض الأخطاء.

## 🧪 الاختبار

تشغيل اختبارات Feature:
```bash
php artisan test
# أو
./vendor/bin/phpunit
```

## 📚 الموارد الإضافية

- [Laravel Resource Controllers](https://laravel.com/docs/requests#form-request-authorization)
- [Laravel Form Requests](https://laravel.com/docs/validation#form-request-validation)
- [Laravel Policies](https://laravel.com/docs/authorization#creating-policies)
- [Laravel Storage](https://laravel.com/docs/filesystem)

## ✅ قائمة الفحص عند إضافة مورد جديد

- [ ] تم إنشاء Model مع Migration
- [ ] تم إنشاء Policy
- [ ] تم تسجيل Policy في AuthServiceProvider
- [ ] تم إنشاء FormRequest classes
- [ ] تم إنشاء Resource Controller
- [ ] تم إضافة routes (Route::resource)
- [ ] تم إنشاء Views مع عرض الأخطاء
- [ ] تم إضافة اختبارات Feature
- [ ] تم التحقق من صحة التطبيق

## 🚀 الخطوات التالية

1. إضافة API Resources/Transformers
2. إضافة Seeders وـ Factories
3. إضافة more comprehensive tests
4. Implement soft deletes حسب الحاجة
