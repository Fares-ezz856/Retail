<?php

use App\Models\Booking;
use App\Models\Tool;
use App\Models\User;
use Illuminate\Cache\TagSet;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class); // لتفعيل مسح قاعدة البيانات في كل مرة

test('create booking successfully', function () {
    // 1. إنشاء مستخدم صاحب الأداة ومستخدم آخر للحجز
    $owner = User::factory()->create();
    $tool = Tool::factory()->create(); // تأكد أن المالك مختلف

    $user = User::factory()->create();

    // 2. تسجيل الدخول
    $this->actingAs($user, 'api');

    // 3. الطلب
    $response = $this->postJson('/api/bookings', [

        'start_date' => '2026-07-01',
        'end_date'   => '2026-07-05',
        'total_price' => 100.00,
        'status' => 'pending',
        'payment_status' => 'unpaid',
        'user_id' => $user->id,
        'tool_id'    => $tool->id,
    ]);

    // 4. التأكد من النتيجة
    $response->assertStatus(201)
             ->assertJsonPath('message', 'Booking created successfully');

    $this->assertDatabaseHas('bookings', [
        'tool_id' => $tool->id,
        'user_id' => $user->id,
    ]);


});
test('cannot book own tool',function(){
    $user=User::factory()->create();
    $tool=Tool::factory()->create([
        'user_id'=>$user->id
    ]);
    $this->actingAs($user,'api');
    $response=$this->post('/api/bookings',[
        'start_date' => '2026-07-01',
        'end_date'   => '2026-07-05',
        'total_price' => 100.00,
        'status' => 'pending',
        'payment_status' => 'unpaid',
        'user_id' => $user->id,
        'tool_id'    => $tool->id,
    ]);
    $response->assertStatus(400)
             ->assertJsonPath('message', 'You cannot book your own tool');
});

test('get booking details',function(){
$user=User::factory()->create();
$tool=Tool::factory()->create();
$this->actingAs($user,'api');
$response=$this->getJson('api/bookings/{lang}',[
    'start_date' => '2026-07-01',
    'end_date'   => '2026-07-05',
    'total_price' => 100.00,
    'status' => 'pending',
    'payment_status' => 'unpaid',
    'user_id' => $user->id,
    'tool_id'    => $tool->id,
]);
$response->assertStatus(200)
         ->assertJsonPath('message', 'Bookings retrieved successfully');
});

test('update booking status',function(){
    $owner = User::factory()->create();
    $renter = User::factory()->create();
    $tool = Tool::factory()->create(['user_id' => $owner->id]);

    $booking = Booking::factory()->create([
        'user_id' => $renter->id,
        'tool_id' => $tool->id,
        'status' => 'pending',
    ]);

    $this->actingAs($owner,'api');
    $response = $this->putJson("api/bookings/{$booking->id}/status",[
        'status' => 'confirmed',
    ]);

    $response->assertStatus(200)
             ->assertJsonPath('message', 'Booking status updated successfully');
    $this->assertDatabaseHas('bookings', [
        'id' => $booking->id,
        'status' => 'confirmed',
    ]);
});
test('delete booking',function(){
    $user=User::factory()->create();
    $tool=Tool::factory()->create();
    $booking=Booking::factory()->create([
        'user_id'=>$user->id,
        'tool_id'=>$tool->id,
        'status'=>'pending',
    ]);
    $this->actingAs($user,'api');
    $response=$this->deleteJson("api/bookings/{$booking->id}");
    $response->assertStatus(200)
             ->assertJsonPath('message', 'Booking deleted successfully');
    $this->assertDatabaseMissing('bookings', [
        'id' => $booking->id,
    ]);
});
