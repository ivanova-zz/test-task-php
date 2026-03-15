*Features*

Real-Time Messaging: Instant message delivery using Laravel Broadcasting and Events.

Private Channels: Secure communication via PrivateChannel, ensuring only the intended receiver can see the messages.

User Directory: Automatically lists all registered users (excluding the currently authenticated user).

Missed Messages: A dedicated system to fetch and display messages received while offline.

Responsive UI: Styled with Tailwind CSS and Flux UI components.

Robust Testing: High test coverage for Controllers, Events, and Layouts.

*Installation*

``` 
git clone git@github.com:ivanova-zz/test-task-php.git .
cd www
cp .env.example .env
php artisan key:generate
docker-compose up -d 