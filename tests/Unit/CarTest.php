<?php

namespace Tests\Feature\Unit;

use App\Events\CarSold;
use App\Jobs\SendEmail;
use App\Mail\CarSoldEmailToDealer;
use App\Models\Car;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class CarTest extends TestCase
{

    use RefreshDatabase;

    public function test_setting_status_to_sold_raises_event(): void
    {
        Event::fake();

        $car = Car::factory()->create(["status" => "in_stock"]);

        $this->assertEquals("in_stock", $car->status);

        $car->setStatus("sold");

        $this->assertEquals("sold", $car->status);

        Event::assertDispatched(CarSold::class, fn($event) => $event->car->id === $car->id);
    }

    public function test_event_queues_job(): void
    {
        Queue::fake();

        $car = Car::factory()->create(["status" => "in_stock"]);

        $this->assertEquals("in_stock", $car->status);

        $car->setStatus("sold");

        $this->assertEquals("sold", $car->status);

        Queue::assertPushed(SendEmail::class, fn ($job) => $job->car->id === $car->id);
    }

    public function test_job_sends_mail(): void
    {
        Mail::fake();
   
        $car = Car::factory()->create(["status" => "in_stock"]);

        $this->assertEquals("in_stock", $car->status);

        $car->setStatus("sold");

        $this->assertEquals("sold", $car->status);

        Mail::assertSent(CarSoldEmailToDealer::class, fn($mail) => $mail->hasTo("dealer@example.com"));
    }

}
