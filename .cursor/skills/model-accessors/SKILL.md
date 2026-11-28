---
name: model-accessors
description: >-
  Extract Eloquent model accessors and computed attributes into traits. Use when
  adding getXxxAttribute(), is_open-style computed fields, or refactoring model
  accessor logic in Mabiti Laravel models.
---

# Model Accessors

Never leave non-trivial accessor logic inline in model classes. Extract into traits.

## Workflow

```
- [ ] 1. Identify accessor and required relationships/scopes
- [ ] 2. Place shared time/logic helpers in app/Core/Traits/
- [ ] 3. Place model-specific accessors in app/Models/{Model}/Traits/
- [ ] 4. Use the trait on the model; keep model file to relationships, scopes, casts
- [ ] 5. Add eager-load scope on trait when accessor is used in list endpoints
- [ ] 6. Eager load in repository queries to avoid N+1
```

## Trait placement

| Trait type | Location | Example |
|------------|----------|---------|
| Reusable helper logic | `app/Core/Traits/` | `EvaluatesShiftHours` |
| Model-specific accessor | `app/Models/{Model}/Traits/` | `HasSalonOpenState` |

## Class structure

### Reusable helper trait (`app/Core/Traits/`)

- `protected` methods only
- No accessors, no relationships
- Accept typed value objects / models as arguments

### Model accessor trait (`app/Models/{Model}/Traits/`)

| Part | Rule |
|------|------|
| Accessor | `get{Name}Attribute()` — thin, delegates to protected helpers |
| Eager-load scope | `scopeWith{Name}()` when accessor hits DB in collections |
| Protected helpers | Query resolution, filtering, business checks |
| Requirements | Document required relationships in PHPDoc |

## Reference pattern

**Salon open state** — canonical example:

| File | Role |
|------|------|
| `app/Core/Traits/EvaluatesShiftHours.php` | `isWithinShiftHours()` time/break check |
| `app/Models/Salon/Traits/HasSalonOpenState.php` | `getIsOpenAttribute()`, `scopeWithTodayShiftTimes()`, `todayActiveShifts()` |
| `app/Models/Salon/Salon.php` | `use HasSalonOpenState;` only |
| `EloquentSalonRepository::getNearestSalons()` | `->withTodayShiftTimes()` |

```php
// Model — accessor NOT defined here
class Salon extends Model
{
    use HasSalonOpenState;
}

// Trait — accessor + eager-load scope
trait HasSalonOpenState
{
    use EvaluatesShiftHours;

    public function getIsOpenAttribute(): bool { /* delegates */ }

    public function scopeWithTodayShiftTimes(Builder $query): Builder { /* eager load */ }
}
```

## Eager loading rule

When an accessor is exposed in API list endpoints:

1. Add `scopeWith{Context}()` on the accessor trait
2. Call that scope in the repository query
3. Inside the accessor, prefer `relationLoaded()` and use the eager-loaded relation

## Anti-patterns

- Do **not** put accessor logic directly in the model when it exceeds a one-liner
- Do **not** query non-existent columns — verify migration/schema first (`day_week` not `date` for `shift_times`)
- Do **not** skip eager-load scopes for list endpoints using computed attributes
- Do **not** put HTTP or repository logic in accessor traits
- Do **not** duplicate shift/time helpers — extract to `app/Core/Traits/`

## Additional resources

- Repository eager loading: [create-repository](../create-repository/SKILL.md)
- Architecture review: [review-architecture](../review-architecture/SKILL.md)
