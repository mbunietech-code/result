#!/usr/bin/env bash
set -e
cd "$(dirname "$0")/.."

gen() {
  local model="$1" panel="$2"
  echo "=== $model -> $panel ==="
  php artisan make:filament-resource "$model" --generate --panel="$panel" --no-interaction || echo "FAILED $model"
}

# Admin panel (SUPER_ADMIN)
for m in School SubscriptionPlan SchoolSubscription; do gen "$m" admin; done

# School panel (SCHOOL_ADMIN)
for m in AcademicYear Term SchoolClass Section Subject GradingScheme \
         Teacher TeacherAssignment Student Guardian \
         Examination Mark Result \
         PaymentService PaymentTransaction \
         SmsTemplate SmsMessage Notification AuditLog Import; do
  gen "$m" school
done

echo "ALL_RESOURCES_DONE"
