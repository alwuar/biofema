<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;

/**
 * Carrito guardado en la sesión: [product_id => cajas] y el código de cupón aplicado.
 */
class Cart
{
    private const KEY = 'cart.items';

    private const COUPON_KEY = 'cart.coupon';

    public function __construct(private Session $session) {}

    /** @return array<int,int> */
    public function raw(): array
    {
        return $this->session->get(self::KEY, []);
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $items = $this->raw();
        $items[$product->id] = max(1, ($items[$product->id] ?? 0) + $quantity);
        $this->session->put(self::KEY, $items);
    }

    public function update(int $productId, int $quantity): void
    {
        $items = $this->raw();
        if ($quantity <= 0) {
            unset($items[$productId]);
        } else {
            $items[$productId] = min($quantity, 9999);
        }
        $this->session->put(self::KEY, $items);
    }

    public function remove(int $productId): void
    {
        $this->update($productId, 0);
    }

    public function clear(): void
    {
        $this->session->forget([self::KEY, self::COUPON_KEY]);
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function isEmpty(): bool
    {
        return $this->raw() === [];
    }

    /**
     * Líneas del carrito con el producto, cantidad y total de línea.
     *
     * @return Collection<int, object{product: Product, quantity: int, total: float}>
     */
    public function lines(): Collection
    {
        $raw = $this->raw();
        if ($raw === []) {
            return collect();
        }

        return Product::query()->where('is_active', true)->whereIn('id', array_keys($raw))->get()
            ->map(fn (Product $p) => (object) [
                'product' => $p,
                'quantity' => $raw[$p->id],
                'total' => round((float) $p->price * $raw[$p->id], 2),
            ])->values();
    }

    public function subtotal(): float
    {
        return round($this->lines()->sum('total'), 2);
    }

    public function boxes(): int
    {
        return (int) $this->lines()->sum('quantity');
    }

    public function applyCoupon(string $code): ?string
    {
        $coupon = Coupon::query()->where('code', strtoupper(trim($code)))->first();
        if (! $coupon) {
            return 'Ese cupón no existe.';
        }
        if ($reason = $coupon->rejectionReason($this->subtotal(), $this->boxes())) {
            return $reason;
        }
        $this->session->put(self::COUPON_KEY, $coupon->code);

        return null;
    }

    public function removeCoupon(): void
    {
        $this->session->forget(self::COUPON_KEY);
    }

    /** El cupón aplicado, si sigue siendo válido para el carrito actual. */
    public function coupon(): ?Coupon
    {
        $code = $this->session->get(self::COUPON_KEY);
        if (! $code) {
            return null;
        }
        $coupon = Coupon::query()->where('code', $code)->first();
        if (! $coupon || $coupon->rejectionReason($this->subtotal(), $this->boxes())) {
            return null;
        }

        return $coupon;
    }

    public function discount(): float
    {
        return $this->coupon()?->discountFor($this->subtotal()) ?? 0.0;
    }

    public function total(): float
    {
        return round($this->subtotal() - $this->discount(), 2);
    }
}
