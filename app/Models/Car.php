<?php

namespace App\Models;

use App\Events\CarSold;
use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;
    
    public function setStatus(string $status): void
    {
        $validStatuses = [
            "in_stock",
            "sold"
        ];

        if (! in_array($status, $validStatuses)) {
            throw new Exception("In valid status");
        }

        $this->status = $status;

        if ($status === "sold") {
            event(new CarSold($this));
        }
    }
}
