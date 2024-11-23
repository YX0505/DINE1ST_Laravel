<?php

// return [

//     /*
//     |--------------------------------------------------------------------------
//     | Authentication Defaults
//     |--------------------------------------------------------------------------
//     |
//     | This option controls the default authentication "guard" and password
//     | reset options for your application. You may change these defaults
//     | as required, but they're a perfect start for most applications.
//     |
//     */

//     'defaults' => [
//         'guard' => 'web',
//         'passwords' => 'users',
//     ],

//     /*
//     |--------------------------------------------------------------------------
//     | Authentication Guards
//     |--------------------------------------------------------------------------
//     |
//     | Next, you may define every authentication guard for your application.
//     | Of course, a great default configuration has been defined for you
//     | here which uses session storage and the Eloquent user provider.
//     |
//     | All authentication drivers have a user provider. This defines how the
//     | users are actually retrieved out of your database or other storage
//     | mechanisms used by this application to persist your user's data.
//     |
//     | Supported: "session"
//     |
//     */

//     'guards' => [
//         'web' => [
//             'driver' => 'session',
//             'provider' => 'users',
//         ],
//     ],

//     /*
//     |--------------------------------------------------------------------------
//     | User Providers
//     |--------------------------------------------------------------------------
//     |
//     | All authentication drivers have a user provider. This defines how the
//     | users are actually retrieved out of your database or other storage
//     | mechanisms used by this application to persist your user's data.
//     |
//     | If you have multiple user tables or models you may configure multiple
//     | sources which represent each model / table. These sources may then
//     | be assigned to any extra authentication guards you have defined.
//     |
//     | Supported: "database", "eloquent"
//     |
//     */

//     'providers' => [
//         'users' => [
//             'driver' => 'eloquent',
//             'model' => App\Models\User::class,
//         ],

//         // 'users' => [
//         //     'driver' => 'database',
//         //     'table' => 'users',
//         // ],
//     ],

//     /*
//     |--------------------------------------------------------------------------
//     | Resetting Passwords
//     |--------------------------------------------------------------------------
//     |
//     | You may specify multiple password reset configurations if you have more
//     | than one user table or model in the application and you want to have
//     | separate password reset settings based on the specific user types.
//     |
//     | The expire time is the number of minutes that each reset token will be
//     | considered valid. This security feature keeps tokens short-lived so
//     | they have less time to be guessed. You may change this as needed.
//     |
//     */

//     'passwords' => [
//         'users' => [
//             'provider' => 'users',
//             'table' => 'password_resets',
//             'expire' => 60,
//             'throttle' => 60,
//         ],
//     ],

//     /*
//     |--------------------------------------------------------------------------
//     | Password Confirmation Timeout
//     |--------------------------------------------------------------------------
//     |
//     | Here you may define the amount of seconds before a password confirmation
//     | times out and the user is prompted to re-enter their password via the
//     | confirmation screen. By default, the timeout lasts for three hours.
//     |
//     */

//     'password_timeout' => 10800,

return [
    'defaults' => [
        'guard' => 'web', // You can keep this as 'web' if you want a default guard for the generic 'users' table.
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users', // Default provider for the 'users' table
        ],

        'customer' => [
            'driver' => 'session',
            'provider' => 'customers', // Provider for the 'customers' table
        ],

        'admin' => [
            'driver' => 'session',
            'provider' => 'admins', // Provider for the 'admins' table
        ],

        'restaurantOwner' => [
            'driver' => 'session',
            'provider' => 'restaurant_owners', // Provider for the 'restaurant_owners' table
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class, // Default model for the 'users' table
        ],

        'customers' => [
            'driver' => 'eloquent',
            'model' => App\Models\Customer::class, // Model for the 'customers' table
        ],

        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\Admin::class, // Model for the 'admins' table
        ],

        'restaurant_owners' => [
            'driver' => 'eloquent',
            'model' => App\Models\RestaurantOwner::class, // Model for the 'restaurant_owners' table
        ],
    ],

    // Password reset settings (optional)
    'passwords' => [
        'users' => [
            'provider' => 'users',
            'email' => 'auth.emails.password',
            'table' => 'password_resets',
            'expire' => 60,
        ],
        'customers' => [
            'provider' => 'customers',
            'email' => 'auth.emails.password',
            'table' => 'password_resets',
            'expire' => 60,
        ],
        'admins' => [
            'provider' => 'admins',
            'email' => 'auth.emails.password',
            'table' => 'password_resets',
            'expire' => 60,
        ],
        'restaurant_owners' => [
            'provider' => 'restaurant_owners',
            'email' => 'auth.emails.password',
            'table' => 'password_resets',
            'expire' => 60,
        ],
    ],
];

