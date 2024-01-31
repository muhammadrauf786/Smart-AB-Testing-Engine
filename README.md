# Smart A/B Testing Engine

A Laravel package for Marketing Automation. Instead of writing multiple variations of a headline manually, you wrap it in a Blade directive (`@abtest('landing_headline', 'Original Headline')`). The system will asynchronously ask an LLM to generate a persuasive Variant B. Users are split 50/50, and their conversions are tracked to find the winner.

## Features
- **Custom Blade Directives:** Effortless integration directly in your views.
- **Asynchronous Variant Generation:** Variant B is generated via a queued background job, so page load speeds are never impacted.
- **Conversion Tracking:** API routes to track clicks or signups, linked back to the specific variant shown.

## Setup & Installation
1. Install dependencies:
   ```bash
   composer install
   ```
2. Copy the environment file and set Queue driver:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Update `.env`:
   ```text
   QUEUE_CONNECTION=database
   OPENAI_API_KEY="sk-..."
   ```
4. Run migrations:
   ```bash
   php artisan migrate
   ```
5. Start server and worker:
   ```bash
   php artisan serve
   php artisan queue:work
   ```
