<?php
/** @noinspection PhpFullyQualifiedNameUsageInspection */
declare(strict_types=1);

use Jp\Tasklog\Application\Controllers\IndexController;
use Jp\Tasklog\Application\Middleware\MiddlewareGroups;
use Jp\Tasklog\Presentation\IndexView;

// Common route parameter definitions.
$id = '{id:\d+}';

// Route definitions.
return [
    ['GET', '/', [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'home',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_HTML,
    ]],

    ['GET', '/board', [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'board',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_HTML,
    ]],
    ['GET', '/data/board', [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\BoardController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\BoardView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['GET', '/daily', [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'daily',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_HTML,
    ]],
    ['GET', '/data/daily', [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\DailyController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\DailyView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', '/daily/add', [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\AddDailyEntryController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\AddDailyEntryView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/daily/$id/edit-category", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditDailyEntryCategoryController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditDailyEntryCategoryView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/daily/$id/edit-date", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditDailyEntryDateController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditDailyEntryDateView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/daily/$id/edit-description", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditDailyEntryDescriptionController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditDailyEntryDescriptionView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/daily/$id/edit-project", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditDailyEntryProjectController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditDailyEntryProjectView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['GET', '/error', [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'error',
        'middlewareClasses' => MiddlewareGroups::ERROR,
    ]],

    ['POST', '/lists/add', [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\AddListController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\AddListView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['GET', '/login', [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'login',
        'middlewareClasses' => MiddlewareGroups::HTML,
    ]],
    ['POST', '/login', [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\LoginController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\LoginView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::JSON,
    ]],

    ['POST', '/logout', [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\LogoutController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\LogoutView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_HTML,
    ]],

    ['POST', '/projects/add', [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\AddProjectController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\AddProjectView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['GET', '/sprints', [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'sprints',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_HTML,
    ]],

    ['GET', '/data/sprints', [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\SprintsController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\SprintsView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', '/sprints/add', [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\AddSprintController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\AddSprintView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['GET', "/sprints/$id", [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'sprint',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_HTML,
    ]],
    ['GET', "/data/sprints/$id", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\SprintController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\SprintView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/sprints/$id/edit-dates", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditSprintDatesController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditSprintDatesView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/sprints/$id/edit-notes-after-md", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditSprintNotesAfterController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditSprintNotesAfterView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/sprints/$id/edit-notes-before-md", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditSprintNotesBeforeController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditSprintNotesBeforeView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['GET', '/sprint-tasks', [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'sprintTasks',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_HTML,
    ]],
    ['GET', '/data/sprint-tasks', [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\SprintTasksController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\SprintTasksView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', '/sprint-tasks/add', [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\AddSprintTaskController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\AddSprintTaskView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/sprint-tasks/$id/edit-category", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditSprintTaskCategoryController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditSprintTaskCategoryView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/sprint-tasks/$id/edit-date-completed", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditSprintTaskDateCompletedController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditSprintTaskDateCompletedView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/sprint-tasks/$id/edit-description", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditSprintTaskDescriptionController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditSprintTaskDescriptionView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/sprint-tasks/$id/edit-extra", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditSprintTaskExtraController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditSprintTaskExtraView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/sprint-tasks/$id/edit-notes-after-md", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditSprintTaskNotesAfterController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditSprintTaskNotesAfterView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/sprint-tasks/$id/edit-notes-before-md", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditSprintTaskNotesBeforeController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditSprintTaskNotesBeforeView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/sprint-tasks/$id/edit-points-earned", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditSprintTaskPointsEarnedController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditSprintTaskPointsEarnedView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/sprint-tasks/$id/edit-points-estimated", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditSprintTaskPointsEstimatedController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditSprintTaskPointsEstimatedView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/sprint-tasks/$id/edit-project", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditSprintTaskProjectController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditSprintTaskProjectView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/sprint-tasks/$id/edit-sprint", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditSprintTaskSprintController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditSprintTaskSprintView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['GET', '/tasks', [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'tasks',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_HTML,
    ]],
    ['GET', '/data/tasks', [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\TasksController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\TasksView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', '/tasks/add', [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\AddTaskController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\AddTaskView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['GET', '/tasks/completed', [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'tasksCompleted',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_HTML,
    ]],
    ['GET', '/data/tasks/completed', [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\TasksCompletedController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\TasksCompletedView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/tasks/$id/edit-category", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditTaskCategoryController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditTaskCategoryView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/tasks/$id/edit-date-completed", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditTaskDateCompletedController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditTaskDateCompletedView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/tasks/$id/edit-date-rejected", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditTaskDateRejectedController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditTaskDateRejectedView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/tasks/$id/edit-description", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditTaskDescriptionController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditTaskDescriptionView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/tasks/$id/edit-notes-md", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditTaskNotesController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditTaskNotesView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/tasks/$id/edit-points-estimated", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditTaskPointsEstimatedController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditTaskPointsEstimatedView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['POST', "/tasks/$id/edit-project", [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\EditTaskProjectController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\EditTaskProjectView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],

    ['GET', '/tasks/rejected', [
        'controllerClass' => IndexController::class,
        'controllerMethod' => 'index',
        'viewClass' => IndexView::class,
        'viewMethod' => 'tasksRejected',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_HTML,
    ]],
    ['GET', '/data/tasks/rejected', [
        'controllerClass' => \Jp\Tasklog\Application\Controllers\TasksRejectedController::class,
        'controllerMethod' => 'setData',
        'viewClass' => \Jp\Tasklog\Presentation\TasksRejectedView::class,
        'viewMethod' => 'getData',
        'middlewareClasses' => MiddlewareGroups::REQUIRE_LOGIN_JSON,
    ]],
];
