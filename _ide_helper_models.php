<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $role
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\RoleFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperRole {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property int|null $schoolclasses_id
 * @property int|null $schools_id
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\schoolclasses> $schoolClasses
 * @property-read int|null $school_classes_count
 * @property-read \App\Models\schools|null $schools
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\scores> $score
 * @property-read int|null $score_count
 * @property-read \Illuminate\Foundation\Auth\User|null $user
 * @method static \Database\Factories\SubjectsFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subjects newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subjects newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subjects query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subjects whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subjects whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subjects whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subjects whereSchoolclassesId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subjects whereSchoolsId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subjects whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperSubjects {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property int $role_id
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\Role|null $role
 * @property-read \App\Models\schools|null $schools
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Subjects> $subjects
 * @property-read int|null $subjects_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\teacherClasses> $teacherClasses
 * @property-read int|null $teacher_classes_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperUser {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property int|null $schools_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\schools|null $school
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Subjects> $subjects
 * @property-read int|null $subjects_count
 * @method static \Database\Factories\schoolclassesFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schoolclasses newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schoolclasses newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schoolclasses query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schoolclasses whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schoolclasses whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schoolclasses whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schoolclasses whereSchoolsId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schoolclasses whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperschoolclasses {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property int $user_id
 * @property string $location
 * @property string|null $logo
 * @property string $type
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\schoolclasses> $schoolclasses
 * @property-read int|null $schoolclasses_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\students> $students
 * @property-read int|null $students_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Subjects> $subjects
 * @property-read int|null $subjects_count
 * @property-read \App\Models\teacherClasses|null $teacherClasses
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\teachers> $teachers
 * @property-read int|null $teachers_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $user
 * @property-read int|null $user_count
 * @method static \Database\Factories\schoolsFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|schools whereUserId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperschools {}
}

namespace App\Models{
/**
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scoreBoard newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scoreBoard newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scoreBoard query()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperscoreBoard {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $exams
 * @property string|null $class_score
 * @property int $students_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\students $students
 * @property-read \App\Models\Subjects|null $subject
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scores newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scores newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scores query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scores whereClassScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scores whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scores whereExams($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scores whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scores whereStudentsId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|scores whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperscores {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property string|null $other_name
 * @property int $schools_id
 * @property int $schoolclasses_id
 * @property string $academic_year
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property-read \App\Models\schools|null $schools
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\scores> $scores
 * @property-read int|null $scores_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\teachers> $teachers
 * @property-read int|null $teachers_count
 * @property-read \App\Models\schools|null $teachersClass
 * @method static \Database\Factories\studentsFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|students newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|students newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|students query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|students whereAcademicYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|students whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|students whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|students whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|students whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|students whereOtherName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|students whereSchoolclassesId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|students whereSchoolsId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|students whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperstudents {}
}

namespace App\Models{
/**
 * @property-read \App\Models\schools|null $schools
 * @method static \Database\Factories\teacherClassesFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teacherClasses newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teacherClasses newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teacherClasses query()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperteacherClasses {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property string $other_name
 * @property int $schools_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers whereOtherName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers whereSchoolsId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|teachers whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperteachers {}
}

