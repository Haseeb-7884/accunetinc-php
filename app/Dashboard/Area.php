<?php

namespace App\Dashboard;

use App\Models\User;
use Illuminate\Support\Collection;

/** The frame around the pages of one dashboard: who is signed in, the menu and the bell. */
abstract class Area
{
    protected const NOTICES = 10;

    public function __construct(public readonly User $user) {}

    public static function for(User $user, bool $admin): self
    {
        return $admin ? new AdminArea($user) : new VendorArea($user);
    }

    /** "Admin" or "Vendor" */
    abstract public function name(): string;

    abstract public function home(): string;

    abstract public function userName(): string;

    /**
     * The menu, in groups. A badge counts what waits for attention.
     *
     * @return array<string, array<int, array{href: string, label: string, icon: string, hint: string, badge?: int}>>
     */
    abstract public function menu(): array;

    /** @return Collection<int, Notice> newest first */
    abstract public function notices(): Collection;

    /** The name of the page that is open. */
    public function currentLabel(): ?string
    {
        return collect($this->menu())->flatten(1)->first(fn (array $item) => $this->isCurrent($item['href']))['label'] ?? null;
    }

    public function isCurrent(string $href): bool
    {
        return $href === $this->home() ? request()->is(ltrim($href, '/')) : request()->is(ltrim($href, '/').'*');
    }
}
