<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\FacultyController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\ProgrammeController;
use App\Http\Controllers\Admin\AcademicLevelController;
use App\Http\Controllers\Admin\AcademicSessionController;
use App\Http\Controllers\Admin\SemesterController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\CourseOfferingController;
use App\Http\Controllers\Admin\StudentProfileController;
use App\Http\Controllers\Admin\LecturerProfileController;
use App\Http\Controllers\Admin\CourseRegistrationController;
use App\Http\Controllers\Admin\LecturerAssignmentController;
use App\Http\Controllers\Admin\AttendanceSessionController;
use App\Http\Controllers\Admin\AttendanceDeviceController;

Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'show'])
        ->name('login');

    Route::get('/login', [LoginController::class, 'show']);

    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Device management
    Route::get('/admin/devices', function () {
        return 'Device Management';
    })->middleware('permission:devices.view');

    // Biometric management
    Route::get('/admin/biometrics', function () {
        return 'Biometric Management';
    })->middleware('permission:biometrics.manage');

    // Audit logs
    Route::get('/admin/audit-logs', function () {
        return 'Audit Logs';
    })->middleware('permission:audit.view');

});

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {

        Route::get('/users', [UserController::class, 'index'])
            ->middleware('permission:users.view')
            ->name('users.index');

        Route::get('/users/create', [UserController::class, 'create'])
            ->middleware('permission:users.create')
            ->name('users.create');

        Route::post('/users', [UserController::class, 'store'])
            ->middleware('permission:users.create')
            ->name('users.store');

        Route::get('/users/{user}', [UserController::class, 'show'])
            ->middleware('permission:users.view')
            ->name('users.show');

        Route::get('/users/{user}/edit', [UserController::class, 'edit'])
            ->middleware('permission:users.edit')
            ->name('users.edit');

        Route::put('/users/{user}', [UserController::class, 'update'])
            ->middleware('permission:users.edit')
            ->name('users.update');

        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->middleware('permission:users.deactivate')
            ->name('users.destroy');

        // Faculty Management
        Route::get('/faculties', [FacultyController::class, 'index'])
            ->middleware('permission:faculties.view')
            ->name('faculties.index');

        Route::post('/faculties', [FacultyController::class, 'store'])
            ->middleware('permission:faculties.create')
            ->name('faculties.store');

        Route::put('/faculties/{faculty}', [FacultyController::class, 'update'])
            ->middleware('permission:faculties.edit')
            ->name('faculties.update');


        // Department Management
        Route::get('/departments', [DepartmentController::class, 'index'])
            ->middleware('permission:departments.view')
            ->name('departments.index');

        Route::get('/departments/create', [DepartmentController::class, 'create'])
            ->middleware('permission:departments.create')
            ->name('departments.create');

        Route::post('/departments', [DepartmentController::class, 'store'])
            ->middleware('permission:departments.create')
            ->name('departments.store');

        Route::get('/departments/{department}/edit', [DepartmentController::class, 'edit'])
            ->middleware('permission:departments.edit')
            ->name('departments.edit');

        Route::put('/departments/{department}', [DepartmentController::class, 'update'])
            ->middleware('permission:departments.edit')
            ->name('departments.update');


        // Programme Management
        Route::get('/programmes', [ProgrammeController::class, 'index'])
            ->middleware('permission:programmes.view')
            ->name('programmes.index');

        Route::get('/programmes/create', [ProgrammeController::class, 'create'])
            ->middleware('permission:programmes.create')
            ->name('programmes.create');

        Route::post('/programmes', [ProgrammeController::class, 'store'])
            ->middleware('permission:programmes.create')
            ->name('programmes.store');

        Route::get('/programmes/{programme}/edit', [ProgrammeController::class, 'edit'])
            ->middleware('permission:programmes.edit')
            ->name('programmes.edit');

        Route::put('/programmes/{programme}', [ProgrammeController::class, 'update'])
            ->middleware('permission:programmes.edit')
            ->name('programmes.update');


        // Academic Level Management
        Route::get('/levels', [AcademicLevelController::class, 'index'])
            ->middleware('permission:levels.view')
            ->name('levels.index');

        Route::get('/levels/create', [AcademicLevelController::class, 'create'])
            ->middleware('permission:levels.manage')
            ->name('levels.create');

        Route::post('/levels', [AcademicLevelController::class, 'store'])
            ->middleware('permission:levels.manage')
            ->name('levels.store');

        Route::get('/levels/{level}/edit', [AcademicLevelController::class, 'edit'])
            ->middleware('permission:levels.manage')
            ->name('levels.edit');

        Route::put('/levels/{level}', [AcademicLevelController::class, 'update'])
            ->middleware('permission:levels.manage')
            ->name('levels.update');

        // Academic Sessions
        Route::middleware('permission:sessions.view')->group(function () {
            Route::get('/academic-sessions', [AcademicSessionController::class, 'index'])
                ->name('academic-sessions.index');
        });

        Route::middleware('permission:sessions.manage')->group(function () {
            Route::get('/academic-sessions/create', [AcademicSessionController::class, 'create'])
                ->name('academic-sessions.create');

            Route::post('/academic-sessions', [AcademicSessionController::class, 'store'])
                ->name('academic-sessions.store');

            Route::get('/academic-sessions/{academicSession}/edit', [AcademicSessionController::class, 'edit'])
                ->name('academic-sessions.edit');

            Route::put('/academic-sessions/{academicSession}', [AcademicSessionController::class, 'update'])
                ->name('academic-sessions.update');
        });

        // Semesters
        Route::middleware('permission:semesters.view')->group(function () {
            Route::get('/semesters', [SemesterController::class, 'index'])
                ->name('semesters.index');
        });

        Route::middleware('permission:semesters.manage')->group(function () {
            Route::get('/semesters/create', [SemesterController::class, 'create'])
                ->name('semesters.create');

            Route::post('/semesters', [SemesterController::class, 'store'])
                ->name('semesters.store');

            Route::get('/semesters/{semester}/edit', [SemesterController::class, 'edit'])
                ->name('semesters.edit');

            Route::put('/semesters/{semester}', [SemesterController::class, 'update'])
                ->name('semesters.update');
        });


        // Course Catalogue
        Route::middleware('permission:courses.view')->group(function () {
            Route::get('/courses', [CourseController::class, 'index'])
                ->name('courses.index');
        });

        Route::middleware('permission:courses.create')->group(function () {
            Route::get('/courses/create', [CourseController::class, 'create'])
                ->name('courses.create');

            Route::post('/courses', [CourseController::class, 'store'])
                ->name('courses.store');
        });

        Route::middleware('permission:courses.edit')->group(function () {
            Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])
                ->name('courses.edit');

            Route::put('/courses/{course}', [CourseController::class, 'update'])
                ->name('courses.update');
        });

        // Course Offerings
        Route::middleware('permission:offerings.view')->group(function () {
            Route::get('/offerings', [CourseOfferingController::class, 'index'])
                ->name('offerings.index');
        });

        Route::middleware('permission:offerings.manage')->group(function () {
            Route::get('/offerings/create', [CourseOfferingController::class, 'create'])
                ->name('offerings.create');

            Route::post('/offerings', [CourseOfferingController::class, 'store'])
                ->name('offerings.store');

            Route::get('/offerings/{offering}/edit', [CourseOfferingController::class, 'edit'])
                ->name('offerings.edit');

            Route::put('/offerings/{offering}', [CourseOfferingController::class, 'update'])
                ->name('offerings.update');
        });
        

        // Student Profiles
        Route::middleware('permission:student-profiles.view')->group(function () {
            Route::get('/students', [StudentProfileController::class, 'index'])
                ->name('students.index');
        });

        Route::middleware('permission:student-profiles.manage')->group(function () {
            Route::get('/students/create', [StudentProfileController::class, 'create'])
                ->name('students.create');

            Route::post('/students', [StudentProfileController::class, 'store'])
                ->name('students.store');

            Route::get('/students/{student}/edit', [StudentProfileController::class, 'edit'])
                ->name('students.edit');

            Route::put('/students/{student}', [StudentProfileController::class, 'update'])
                ->name('students.update');
        });

        // Lecturer Profiles
        Route::middleware('permission:lecturer-profiles.view')->group(function () {
            Route::get('/lecturers', [LecturerProfileController::class, 'index'])
                ->name('lecturers.index');
        });

        Route::middleware('permission:lecturer-profiles.manage')->group(function () {
            Route::get('/lecturers/create', [LecturerProfileController::class, 'create'])
                ->name('lecturers.create');

            Route::post('/lecturers', [LecturerProfileController::class, 'store'])
                ->name('lecturers.store');

            Route::get('/lecturers/{lecturer}/edit', [LecturerProfileController::class, 'edit'])
                ->name('lecturers.edit');

            Route::put('/lecturers/{lecturer}', [LecturerProfileController::class, 'update'])
                ->name('lecturers.update');
        });

        // Course Registrations
        Route::middleware('permission:registrations.view')->group(function () {
            Route::get('/registrations', [CourseRegistrationController::class, 'index'])
                ->name('registrations.index');
        });

        Route::middleware('permission:registrations.manage')->group(function () {
            Route::get('/registrations/create', [CourseRegistrationController::class, 'create'])
                ->name('registrations.create');

            Route::post('/registrations', [CourseRegistrationController::class, 'store'])
                ->name('registrations.store');

            Route::patch('/registrations/{registration}/status', [
                CourseRegistrationController::class,
                'updateStatus',
            ])->name('registrations.status');
        });

        // Lecturer Assignments
        Route::middleware('permission:lecturer-assignments.view')->group(function () {
            Route::get('/lecturer-assignments', [
                LecturerAssignmentController::class,
                'index',
            ])->name('lecturer-assignments.index');
        });

        Route::middleware('permission:lecturer-assignments.manage')->group(function () {
            Route::get('/lecturer-assignments/create', [
                LecturerAssignmentController::class,
                'create',
            ])->name('lecturer-assignments.create');

            Route::post('/lecturer-assignments', [
                LecturerAssignmentController::class,
                'store',
            ])->name('lecturer-assignments.store');

            Route::delete('/offerings/{offering}/lecturers/{lecturer}', [
                LecturerAssignmentController::class,
                'destroy',
            ])->name('lecturer-assignments.destroy');
        });


        
        // Attendance Session Management

        Route::middleware('permission:attendance-sessions.view')->group(function () {

            Route::get('/attendance-sessions', [
                AttendanceSessionController::class,
                'index',
            ])->name('attendance-sessions.index');

        });

        // Put the static /create route before the dynamic {attendanceSession} route.
        Route::middleware('permission:attendance-sessions.manage')->group(function () {

            Route::get('/attendance-sessions/create', [
                AttendanceSessionController::class,
                'create',
            ])->name('attendance-sessions.create');

            Route::post('/attendance-sessions', [
                AttendanceSessionController::class,
                'store',
            ])->name('attendance-sessions.store');

            Route::patch('/attendance-sessions/{attendanceSession}/cancel', [
                AttendanceSessionController::class,
                'cancel',
            ])->name('attendance-sessions.cancel');

        });

        Route::middleware('permission:attendance-sessions.view')->group(function () {

            Route::get('/attendance-sessions/{attendanceSession}', [
                AttendanceSessionController::class,
                'show',
            ])->whereNumber('attendanceSession')
            ->name('attendance-sessions.show');

        });


        
        // Attendance Device Management

        Route::middleware('permission:attendance-devices.view')->group(function () {
            Route::get('/devices', [
                AttendanceDeviceController::class,
                'index',
            ])->name('devices.index');
        });

        Route::middleware('permission:attendance-devices.manage')->group(function () {
            Route::get('/devices/create', [
                AttendanceDeviceController::class,
                'create',
            ])->name('devices.create');

            Route::post('/devices', [
                AttendanceDeviceController::class,
                'store',
            ])->name('devices.store');
        });

        Route::middleware('permission:attendance-devices.view')->group(function () {
            Route::get('/devices/{device}', [
                AttendanceDeviceController::class,
                'show',
            ])->whereNumber('device')->name('devices.show');
        });

        Route::middleware('permission:attendance-devices.manage')->group(function () {
            Route::get('/devices/{device}/edit', [
                AttendanceDeviceController::class,
                'edit',
            ])->whereNumber('device')->name('devices.edit');

            Route::put('/devices/{device}', [
                AttendanceDeviceController::class,
                'update',
            ])->whereNumber('device')->name('devices.update');

            Route::patch('/devices/{device}/activate', [
                AttendanceDeviceController::class,
                'activate',
            ])->whereNumber('device')->name('devices.activate');

            Route::patch('/devices/{device}/deactivate', [
                AttendanceDeviceController::class,
                'deactivate',
            ])->whereNumber('device')->name('devices.deactivate');

            Route::patch('/devices/{device}/revoke', [
                AttendanceDeviceController::class,
                'revoke',
            ])->whereNumber('device')->name('devices.revoke');

            Route::patch('/devices/{device}/rotate-secret', [
                AttendanceDeviceController::class,
                'rotateSecret',
            ])->whereNumber('device')->name('devices.rotate-secret');
        });


    });