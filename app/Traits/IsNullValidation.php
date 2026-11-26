<?php

namespace App\Traits;

use Illuminate\Http\Exceptions\HttpResponseException;

trait IsNullValidation
{
    public function isNullValidation($data)
    {
        if(!$data){ {
                throw new HttpResponseException(response([
                    'errors' => [
                        'message' => [
                            'not found'
                        ]
                    ]
                ], 400));
            }

        }
    }
}
