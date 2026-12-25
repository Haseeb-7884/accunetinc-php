<?php

namespace App\Support;

use App\Models\Article;
use App\Models\Faq;
use App\Models\Plan;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Support\Collection;

/** The website's texts and prices. They are managed in the admin area. */
class Content
{
    /** @return Collection<int, array<string, mixed>> */
    public static function services(): Collection
    {
        return once(fn () => Service::where('active', true)->orderBy('sort')->oldest()->get()->toBase()->map->attributesToArray());
    }

    /** @return array<string, mixed>|null */
    public static function service(string $slug): ?array
    {
        return self::services()->firstWhere('slug', $slug);
    }

    /** @return Collection<string, Plan> by their id */
    public static function plans(): Collection
    {
        return once(fn () => Plan::orderBy('sort')->get()->keyBy('id'));
    }

    /** @return Collection<int, Article> newest first */
    public static function articles(): Collection
    {
        return once(fn () => Article::where('active', true)->where('published_on', '<=', now())->latest('published_on')->latest()->get());
    }

    /** @return Collection<string, array{title: string, text: string, items: Collection<int, array<string, mixed>>}> by topic */
    public static function faqGroups(): Collection
    {
        $faqs = once(fn () => Faq::where('active', true)->orderBy('sort')->oldest()->get()->toBase()
            ->map(fn (Faq $faq) => ['topic' => $faq->topic, 'home' => $faq->home, 'q' => $faq->question, 'a' => self::fill($faq->answer)])
            ->groupBy('topic'));

        return collect(Faq::TOPICS)->intersectByKeys($faqs)->map(fn (array $topic, string $id) => [...$topic, 'items' => $faqs[$id]]);
    }

    /** @return Collection<int, array<string, mixed>> */
    public static function homeFaqs(): Collection
    {
        return self::faqGroups()->pluck('items')->flatten(1)->where('home', true)->values();
    }

    /** @return array<string, array<string, mixed>> */
    public static function assistant(): array
    {
        $steps = config('assistant');
        array_walk_recursive($steps, function (mixed &$value) {
            $value = is_string($value) ? self::fill($value) : $value;
        });

        return $steps;
    }

    /**
     * How a booking can be paid.
     *
     * @return array<string, array{title: string, tag: string, gets: array<int, string>, terms: array<int, string>}>
     */
    public static function payOptions(): array
    {
        return [
            'now' => ['title' => 'Pay now', 'tag' => 'Priority', 'gets' => self::company('pay_now_gets'), 'terms' => []],
            'later' => ['title' => 'Pay later', 'tag' => 'Standard', 'gets' => self::company('pay_later_gets'), 'terms' => self::company('pay_later_terms')],
        ];
    }

    /**
     * A company detail, such as 'email' or 'founded'. database/content/settings.php lists them.
     *
     * @return string|array<int, string>|null
     */
    public static function company(string $key): string|array|null
    {
        return once(fn () => Setting::all()->pluck('value', 'key'))->get($key);
    }

    public static function address(): string
    {
        return self::company('street').', '.self::company('city').', '.self::company('region').' '.self::company('postal_code');
    }

    /**
     * What can be used in FAQ answers and in the chat assistant, so prices and contact details
     * only have to be changed in one place.
     *
     * @return array<string, string>
     */
    public static function placeholders(): array
    {
        return once(function () {
            $values = ['{address}' => self::address()];
            foreach (['email', 'city', 'founded', 'maps_url', 'support_app_name', 'support_app_url'] as $key) {
                $values['{'.$key.'}'] = self::company($key);
            }
            foreach (self::plans() as $id => $plan) {
                $values += ["{{$id}.name}" => $plan->name, "{{$id}.price}" => $plan->price, "{{$id}.unit}" => $plan->unit];
            }

            return $values;
        });
    }

    private static function fill(string $text): string
    {
        return strtr($text, self::placeholders());
    }
}
