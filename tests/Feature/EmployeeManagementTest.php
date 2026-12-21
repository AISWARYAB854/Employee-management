<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployeeManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function payload(): array
    {
        return ['name' => 'Asha Patel', 'email' => 'asha@example.com', 'phone' => '+919876543210', 'date_of_birth' => '1995-03-10', 'gender' => 'Female', 'address' => 'Pune', 'department_id' => Department::firstOrCreate(['name' => 'Engineering'])->id];
    }

    public function test_guests_are_redirected_from_management(): void
    {
        foreach (['get' => ['/employees', '/employees/create', '/employees/1', '/employees/1/edit', '/departments'], 'post' => ['/employees', '/departments', '/logout'], 'put' => ['/employees/1', '/departments/1'], 'delete' => ['/employees/1', '/departments/1']] as $method => $urls) {
            foreach ($urls as $url) {
                $this->$method($url)->assertRedirect('/login');
            }
        }
    }

    public function test_admin_can_login_and_logout(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'incorrect'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/employees');
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_employee_crud_and_photo_cleanup(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $data = $this->payload();
        $this->post('/employees', $data + ['profile_photo' => UploadedFile::fake()->image('photo.jpg')])->assertRedirect('/employees');
        $employee = Employee::firstOrFail();
        $old = $employee->profile_photo;
        Storage::disk('public')->assertExists($old);
        $this->get('/employees/'.$employee->id)->assertOk()->assertSee('Asha Patel')->assertSee('Engineering');
        $this->get('/employees/'.$employee->id.'/edit')->assertOk();
        $this->put('/employees/'.$employee->id, array_replace($data, ['name' => 'Asha Shah', 'profile_photo' => UploadedFile::fake()->image('new.png')]))->assertRedirect('/employees');
        $this->assertDatabaseHas('employees', ['id' => $employee->id, 'name' => 'Asha Shah']);
        Storage::disk('public')->assertMissing($old);
        $path = $employee->fresh()->profile_photo;
        $this->delete('/employees/'.$employee->id)->assertRedirect('/employees');
        $this->assertModelMissing($employee);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_validation_rejects_bad_employee_data(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->payload();
        $this->post('/employees', [])->assertSessionHasErrors(['name', 'email', 'phone', 'date_of_birth', 'gender', 'address', 'department_id']);
        $this->post('/employees', array_replace($data, ['email' => 'bad', 'phone' => 'abc', 'date_of_birth' => '2999-01-01', 'gender' => 'invalid', 'department_id' => 999, 'profile_photo' => UploadedFile::fake()->create('bad.txt', 10, 'text/plain')]))->assertSessionHasErrors(['email', 'phone', 'date_of_birth', 'gender', 'department_id', 'profile_photo']);
        $this->assertDatabaseCount('employees', 0);
        $this->post('/employees', $data)->assertRedirect('/employees');
        $this->post('/employees', $data)->assertSessionHasErrors('email');
        $this->assertDatabaseCount('employees', 1);
    }

    public function test_department_crud_prevents_deleting_assigned_department(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/departments', ['name' => 'Finance'])->assertSessionHasNoErrors();
        $department = Department::firstOrFail();
        $this->put('/departments/'.$department->id, ['name' => 'Accounts'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('departments', ['id' => $department->id, 'name' => 'Accounts']);
        $data = $this->payload();
        $employee = Employee::create($data);
        $this->delete('/departments/'.$employee->department_id)->assertSessionHasErrors('department');
        $this->assertDatabaseHas('departments', ['id' => $employee->department_id]);
        $this->delete('/departments/'.$department->id)->assertSessionHasNoErrors();
        $this->assertModelMissing($department);
        $this->get('/departments')->assertOk();
    }

    public function test_search_pagination_and_escaped_output(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->payload();
        for ($i = 1; $i <= 12; $i++) {
            Employee::create(array_replace($data, ['name' => 'Person '.str_pad((string) $i, 2, '0', STR_PAD_LEFT), 'email' => "p{$i}@example.com"]));
        }
        $this->get('/employees')->assertOk()->assertSee('Person 01')->assertDontSee('Person 11');
        $this->get('/employees?page=2')->assertOk()->assertSee('Person 11');
        $this->get('/employees?search=Person+12')->assertOk()->assertSee('Person 12')->assertDontSee('Person 01');
        $this->get('/employees?search=Engineering')->assertOk()->assertSee('search=Engineering', false);
        $employee = Employee::create(array_replace($data, ['name' => '<script>alert(1)</script>']));
        $this->get('/employees/'.$employee->id)->assertOk()->assertSee('<script>alert(1)</script>')->assertDontSee('<script>alert(1)</script>', false);
        $this->get('/employees/create')->assertOk()->assertSee('Engineering');
    }
}
