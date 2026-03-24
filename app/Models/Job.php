<?php

namespace App\Models;


class Job 
{
    public static function all()
    {
        return [
            [
                "id" => 1,
                "title" => "Software Engineer",
                "company" => "Google",
                "location" => "Mountain View, CA",
                "description" => "We are looking for a Software Engineer to join our team.",
            ],
            [
                "id" => 2,
                "title" => "Product Manager",
                "company" => "Facebook",
                "location" => "Menlo Park, CA",
                "description" => "We are looking for a Product Manager to join our team.",
            ],
        ];
    }
}
