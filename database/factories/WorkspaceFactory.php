<?php

namespace Database\Factories;

use App\Modules\Identity\Domain\Models\User;
use App\Modules\Workspace\Domain\Models\Workspace;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Workspace>
 */
class WorkspaceFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Workspace>
     */
    protected $model = Workspace::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'type' => 'team',
            'owner_id' => User::factory(),
        ];
    }

    /**
     * Workspace personal dengan membership owner.
     */
    public function personal(?User $owner = null): static
    {
        return $this->state(fn () => [
            'type' => 'personal',
            'owner_id' => $owner?->getKey() ?? User::factory(),
        ])->afterCreating(function (Workspace $workspace) use ($owner): void {
            $owner ??= $workspace->owner;
            $workspace->members()->create([
                'user_id' => $owner->getKey(),
                'role' => 'owner',
            ]);
        });
    }

    /**
     * Workspace tim dengan membership owner.
     */
    public function team(?User $owner = null): static
    {
        return $this->state(fn () => [
            'type' => 'team',
            'owner_id' => $owner?->getKey() ?? User::factory(),
        ])->afterCreating(function (Workspace $workspace) use ($owner): void {
            $owner ??= $workspace->owner;
            $workspace->members()->create([
                'user_id' => $owner->getKey(),
                'role' => 'owner',
            ]);
        });
    }
}
