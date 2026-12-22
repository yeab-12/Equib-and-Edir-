<?php

namespace Tests\Unit;

use App\Support\PhoneNumber;
use PHPUnit\Framework\TestCase;

class PhoneNumberTest extends TestCase
{
    public function test_normalizes_local_and_international_numbers(): void
    {
        $this->assertSame('+251912345678', PhoneNumber::normalize('0912345678'));
        $this->assertSame('+251912345678', PhoneNumber::normalize('+251 91 234 56 78'));
        $this->assertSame('+251912345678', PhoneNumber::normalize('251912345678'));
    }

    public function test_rejects_invalid_numbers(): void
    {
        $this->assertNull(PhoneNumber::normalize('12345'));
        $this->assertNull(PhoneNumber::normalize('+254912345678'));
        $this->assertNull(PhoneNumber::normalize(null));
    }
}
