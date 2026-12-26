<?php

declare(strict_types=1);

namespace Wexample\Helpers\Tests\Unit\Helper;

use PHPUnit\Framework\TestCase;
use Wexample\Helpers\Helper\EmojiHelper;

class EmojiHelperTest extends TestCase
{
    public function testEmojisLeaveTheTextAndTheSpacesTheyStoodBetween(): void
    {
        $this->assertSame('Votre site consomme trop ?', EmojiHelper::removeEmojis('🌍 Votre site 🚀 consomme trop ?'));
        $this->assertSame("Ma règle d’or\nUn conseil", EmojiHelper::removeEmojis("❤️ Ma règle d’or\n💬 Un conseil"));
        $this->assertSame('Un bureau bien rangé, pour un esprit allégé.', EmojiHelper::removeEmojis('Un bureau bien rangé 🧹, pour un esprit allégé 🧘.'));
    }

    public function testComposedEmojisGoWhole(): void
    {
        // A flag, a skin tone, a family joined, a keycap.
        $this->assertSame('Pour la France', EmojiHelper::removeEmojis('🇫🇷 Pour la France 👍🏽👨‍👩‍👧 1️⃣'));
    }

    public function testWhatATextWritesStays(): void
    {
        $this->assertSame('Wexample© et Marque® et Nom™ → suite : 100 % #1', EmojiHelper::removeEmojis('Wexample© et Marque® et Nom™ → suite : 100 % #1'));
    }
}
