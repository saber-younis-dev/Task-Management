<?php

namespace Tests\Unit;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    // Test: User creation with basic attributes
    public function test_user_can_be_created_with_required_attributes()
    {
        $userData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'role' => 'user',
        ];

        $user = User::create($userData);

        $this->assertDatabaseHas('users', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'role' => 'user',
        ]);
        $this->assertEquals('John Doe', $user->name);
        $this->assertEquals('john@example.com', $user->email);
    }

    // Test: User email must be unique
    public function test_user_email_must_be_unique()
    {
        User::factory()->create(['email' => 'test@example.com']);

        $this->expectException(\Illuminate\Database\QueryException::class);

        User::create([
            'name' => 'Another User',
            'email' => 'test@example.com', // Duplicate email
            'password' => 'password123',
        ]);
    }

    // Test: User password is hashed
    public function test_user_password_is_hashed()
    {
        $user = User::factory()->create(['password' => 'plain-password']);

        $this->assertNotEquals('plain-password', $user->password);
        $this->assertTrue(\Hash::check('plain-password', $user->password));
    }

    // Test: User has many assigned tasks relationship
    public function test_user_has_many_assigned_tasks()
    {
        $user = User::factory()->create();
        $creator = User::factory()->create();

        $tasks = Task::factory()->count(3)->create([
            'assigned_to' => $user->id,
            'created_by' => $creator->id,
        ]);

        $this->assertCount(3, $user->assignedTasks);
        $this->assertInstanceOf(Task::class, $user->assignedTasks->first());

        // Verify each task is assigned to this user
        $user->assignedTasks->each(function ($task) use ($user) {
            $this->assertEquals($user->id, $task->assigned_to);
        });
    }

    // Test: User has many created tasks relationship
    public function test_user_has_many_created_tasks()
    {
        $creator = User::factory()->create();
        $assignee = User::factory()->create();

        $tasks = Task::factory()->count(4)->create([
            'created_by' => $creator->id,
            'assigned_to' => $assignee->id,
        ]);

        $this->assertCount(4, $creator->createdTasks);
        $this->assertInstanceOf(Task::class, $creator->createdTasks->first());

        // Verify each task was created by this user
        $creator->createdTasks->each(function ($task) use ($creator) {
            $this->assertEquals($creator->id, $task->created_by);
        });
    }

    // Test: User can be both creator and assignee of different tasks
    public function test_user_can_be_both_creator_and_assignee()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        // User creates some tasks and assigns them to others
        Task::factory()->count(2)->create([
            'created_by' => $user->id,
            'assigned_to' => $otherUser->id,
        ]);

        // User is assigned some tasks created by others
        Task::factory()->count(3)->create([
            'created_by' => $otherUser->id,
            'assigned_to' => $user->id,
        ]);

        $this->assertCount(2, $user->createdTasks);
        $this->assertCount(3, $user->assignedTasks);
    }

    // Test: User admin role functionality
    public function test_user_can_be_admin()
    {
        $adminUser = User::factory()->create(['role' => 'admin']);
        $regularUser = User::factory()->create(['role' => 'user']);

        $this->assertTrue($adminUser->isAdmin());
        $this->assertFalse($regularUser->isAdmin());
    }

    // Test: User can have no assigned tasks
    public function test_user_can_have_no_assigned_tasks()
    {
        $user = User::factory()->create();

        $this->assertCount(0, $user->assignedTasks);
        $this->assertEmpty($user->assignedTasks);
    }

    // Test: User can have no created tasks
    public function test_user_can_have_no_created_tasks()
    {
        $user = User::factory()->create();

        $this->assertCount(0, $user->createdTasks);
        $this->assertEmpty($user->createdTasks);
    }

    // Test: User model has proper attributes hidden from serialization
    public function test_user_hides_sensitive_attributes()
    {
        $user = User::factory()->create();
        $userArray = $user->toArray();

        $this->assertArrayNotHasKey('password', $userArray);
        $this->assertArrayNotHasKey('remember_token', $userArray);

        // But should have other attributes
        $this->assertArrayHasKey('name', $userArray);
        $this->assertArrayHasKey('email', $userArray);
        $this->assertArrayHasKey('role', $userArray);
    }


    // Test: User factory creates valid users
    public function test_user_factory_creates_valid_users()
    {
        $user = User::factory()->create();

        $this->assertNotNull($user->name);
        $this->assertNotNull($user->email);
        $this->assertNotNull($user->password);
        $this->assertTrue(filter_var($user->email, FILTER_VALIDATE_EMAIL) !== false);
    }
}
