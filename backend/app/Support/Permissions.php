<?php

namespace App\Support;

use App\Enums\Role;

/**
 * Single source of truth for RBAC permissions and their default role mapping
 * (Software Design Document §10, API Specification §1.10 / §2).
 */
final class Permissions
{
    /** @return list<string> */
    public static function all(): array
    {
        return array_values(array_unique(array_merge(...array_values(self::matrix()))));
    }

    /**
     * role value => list of permission strings.
     *
     * @return array<string, list<string>>
     */
    public static function matrix(): array
    {
        $platform = [
            'schools.view', 'schools.create', 'schools.update',
            'plans.manage', 'subscriptions.manage',
            'platform.settings', 'platform.dashboard',
            'platform.payments.view', 'platform.sms.view', 'platform.audit.view',
            'users.manage',
        ];

        $schoolAdmin = [
            'school.view', 'school.update', 'school.settings', 'school.dashboard',
            'services.view', 'services.manage',
            'academics.manage',
            'teachers.view', 'teachers.manage',
            'students.view', 'students.manage',
            'parents.view', 'parents.manage',
            'imports.manage',
            'exams.view', 'exams.create', 'exams.update',
            'marks.view', 'marks.oversee',
            'results.view', 'results.process', 'results.approve', 'results.publish', 'results.adjust',
            'analytics.view',
            'reports.view',
            'sms.view', 'sms.configure', 'sms.send',
            'audit.view',
            'notifications.view',
        ];

        $teacher = [
            'marks.view', 'marks.create', 'marks.submit', 'marks.update',
            'analytics.view',
            'notifications.view',
        ];

        $parent = [
            'results.view.own', 'payments.view', 'payments.create',
            'notifications.view',
        ];

        $student = [
            'results.view.own',
            'notifications.view',
        ];

        return [
            Role::SuperAdmin->value => array_merge($platform, $schoolAdmin), // platform can do everything a school can
            Role::SchoolAdmin->value => $schoolAdmin,
            Role::Teacher->value => $teacher,
            Role::Parent->value => $parent,
            Role::Student->value => $student,
        ];
    }
}
