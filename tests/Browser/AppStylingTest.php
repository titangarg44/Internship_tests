<?php

namespace Tests\Browser;

use Facebook\WebDriver\WebDriverBy;
use Illuminate\Support\Str;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use Throwable;

class AppStylingTest extends DuskTestCase
{
    /**
     * Colors to be reused
     */
    private const COLORS = [
        'primary' => 'rgba(15, 131, 82, 1)', // #0F8352
        'primary-darker' => 'rgba(10, 87, 55, 1)', // #0A5737
    ];

    /**
     * Styling constants for testing
     */
    private const STYLING_VALUES = [
        'font-family' => 'Montserrat',
        'button-color' => self::COLORS['primary'],
        'button-color-hover' => 'rgba(20, 174, 109, 1)', // #14AE6D
        'button-color-active' => self::COLORS['primary-darker'],
        'header-icon-color' => 'rgba(2, 23, 14, 1)', // #02170E
        'header-icon-color-hover' => self::COLORS['primary'],
        'header-icon-color-active' => self::COLORS['primary-darker'],
        'link-color' => 'rgba(2, 23, 14, 1)', // #02170E
        'link-color-hover' => self::COLORS['primary'],
        'link-color-active' => self::COLORS['primary-darker'],
        'header-link-underline' => 'none',
        'header-link-underline-hover' => 'none',
        'header-link-underline-active' => 'none',
        'header-link-font-weight' => '500',
        'header-bar-shadow' => 'drop-shadow(rgba(0, 0, 0, 0.25) 0px 1px 8px)',
        'forgot-password-color' => 'rgba(109, 109, 109, 1)', // #6D6D6D
        'forgot-password-color-hover' => self::COLORS['primary'],
        'forgot-password-color-active' => self::COLORS['primary-darker'],
        'forgot-password-decoration' => 'underline',
        'checkbox-border-radius' => '4px',
        'checkbox-border-color-hover' => 'rgb(15, 131, 82)', // #0F8352
        'checkbox-checked-color' => self::COLORS['primary'],
    ];

    /**
     * Normalize color strings so rgba(r,g,b,1) matches rgb(r,g,b).
     */
    private function normalizeColor(string $value): string
    {
        return preg_replace_callback(
            '/rgba\(\s*(\d+),\s*(\d+),\s*(\d+),\s*1\s*\)/',
            fn ($m) => "rgb({$m[1]}, {$m[2]}, {$m[3]})",
            $value
        );
    }

    /**
     * @return void
     */
    private function assertElementStyling($element, $stylingValueKey, $attributeToAssert, $errorMsg)
    {
        $expected = $this->normalizeColor(Str::lower(self::STYLING_VALUES[$stylingValueKey]));
        $actual = $this->normalizeColor(Str::lower($element->getCSSValue($attributeToAssert)));
        $this->assertEquals($expected, $actual, $errorMsg);
    }

    /**
     * Try primary property/value, then fall back to alternative pairs.
     *
     * @param  string  $primaryProperty  CSS property name
     * @param  string  $primaryValueKey  Key in STYLING_VALUES
     * @param  array  $fallbacks  [['property' => ..., 'valueKey' => ...], ...] or [['property' => ..., 'contains' => ...], ...]
     */
    private function assertElementStylingWithFallbacks(
        $element,
        string $primaryProperty,
        string $primaryValueKey,
        array $fallbacks,
        string $errorMsg
    ) {
        $expected = $this->normalizeColor(Str::lower(self::STYLING_VALUES[$primaryValueKey]));
        $actual = $this->normalizeColor(Str::lower($element->getCSSValue($primaryProperty)));

        if ($expected === $actual) {
            $this->assertTrue(true);

            return;
        }

        foreach ($fallbacks as $fb) {
            $fbActual = $this->normalizeColor(Str::lower($element->getCSSValue($fb['property'])));
            if (isset($fb['valueKey'])) {
                $fbExpected = $this->normalizeColor(Str::lower(self::STYLING_VALUES[$fb['valueKey']]));
                if ($fbExpected === $fbActual) {
                    $this->assertTrue(true);

                    return;
                }
            } elseif (isset($fb['contains'])) {
                if (Str::contains($fbActual, Str::lower($fb['contains']))) {
                    $this->assertTrue(true);

                    return;
                }
            }
        }

        $this->fail($errorMsg." (primary: {$primaryProperty}={$actual}, expected {$expected})");
    }

    /**
     * @return void
     */
    private function checkElementStylingWithStates(
        $browser,
        $element,
        $attributeToCheck,
        $expectedValue,
        $errorMessage = 'Element'
    ) {
        $this->assertElementStyling(
            $element,
            $expectedValue,
            $attributeToCheck,
            sprintf('%s has incorrect %s.', $errorMessage, $attributeToCheck)
        );

        $browser->driver->getMouse()->mouseMove($element->getCoordinates());
        $this->assertElementStyling(
            $element,
            sprintf('%s-hover', $expectedValue),
            $attributeToCheck,
            sprintf('%s has incorrect hover %s.', $errorMessage, $attributeToCheck)
        );

        $browser->driver->getMouse()->mouseDown($element->getCoordinates());
        $this->assertElementStyling(
            $element,
            sprintf('%s-active', $expectedValue),
            $attributeToCheck,
            sprintf('%s has incorrect active %s.', $errorMessage, $attributeToCheck)
        );
        $browser->driver->getMouse()->mouseUp();
    }

    /**
     * @return void
     *
     * @throws Throwable
     */
    public function test_is_correct_font_family()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/');
            $tag = $browser->driver->findElement(WebDriverBy::tagName('body'));
            $fontFamily = str_replace('"', '', Str::lower($tag->getCSSValue('font-family')));
            $this->assertTrue(
                Str::startsWith($fontFamily, Str::lower(self::STYLING_VALUES['font-family'])),
                'Body has incorrect font family'
            );
        });
    }

    /**
     * @return void
     *
     * @throws Throwable
     */
    public function test_is_button_correct_color()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/');
            foreach ($browser->driver->findElements(WebDriverBy::tagName('button')) as $tag) {
                $this->checkElementStylingWithStates(
                    $browser,
                    $tag,
                    'background-color',
                    'button-color',
                    sprintf('Button with text %s', $tag->getText())
                );
            }
        });
    }

    /**
     * @return void
     *
     * @throws Throwable
     */
    public function test_is_header_icons_correct_color()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/');
            foreach ($browser->driver->findElements(WebDriverBy::cssSelector('[data-test=header-icon]')) as $tag) {
                $this->checkElementStylingWithStates(
                    $browser,
                    $tag,
                    'color',
                    'header-icon-color',
                    'Header icon'
                );
            }
        });
    }

    /**
     * @return void
     *
     * @throws Throwable
     */
    public function test_is_header_links_correct_color()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/');
            foreach ($browser->driver->findElements(WebDriverBy::cssSelector('[data-test=header-link]')) as $tag) {
                $this->checkElementStylingWithStates(
                    $browser,
                    $tag,
                    'color',
                    'link-color',
                    sprintf('Header link with text "%s"', $tag->getText())
                );
            }
        });
    }

    /**
     * @return void
     *
     * @throws Throwable
     */
    public function test_is_header_links_without_underline()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/');
            foreach ($browser->driver->findElements(WebDriverBy::cssSelector('[data-test=header-link]')) as $tag) {
                $this->checkElementStylingWithStates(
                    $browser,
                    $tag,
                    'text-decoration-line',
                    'header-link-underline',
                    sprintf('Header link with text "%s"', $tag->getText())
                );
            }
        });
    }

    /**
     * @return void
     *
     * @throws Throwable
     */
    public function test_is_header_links_correct_weight()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/');
            foreach ($browser->driver->findElements(WebDriverBy::cssSelector('[data-test=header-link]')) as $tag) {
                $this->assertElementStyling(
                    $tag,
                    'header-link-font-weight',
                    'font-weight',
                    sprintf('Header link with text "%s"', $tag->getText())
                );
            }
        });
    }

    /**
     * @return void
     *
     * @throws Throwable
     */
    public function test_is_header_links_uppercase()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/');
            foreach ($browser->driver->findElements(WebDriverBy::cssSelector('[data-test=header-link]')) as $tag) {
                $this->assertTrue(
                    ctype_upper(preg_replace('/[^a-zA-Z]/', '', $tag->getText())),
                    sprintf('Header link with text "%s" is not uppercase.', $tag->getText())
                );
            }
        });
    }

    /**
     * @return void
     *
     * @throws Throwable
     */
    public function test_does_header_bar_have_shadow()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/');
            $tag = $browser->driver->findElement(WebDriverBy::cssSelector('[data-test=header-bar]'));
            $this->assertElementStylingWithFallbacks(
                $tag,
                'filter',
                'header-bar-shadow',
                [
                    ['property' => 'box-shadow', 'contains' => '0px 1px 8px'],
                ],
                'Header bar has missing/incorrect shadow.'
            );
        });
    }

    /**
     * @return void
     *
     * @throws Throwable
     */
    public function test_forgot_password_color()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/');
            $tag = $browser->driver->findElement(WebDriverBy::linkText('Forgot Your Password?'));
            $this->checkElementStylingWithStates(
                $browser,
                $tag,
                'color',
                'forgot-password-color',
                'Forgot password link'
            );
        });
    }

    /**
     * @return void
     *
     * @throws Throwable
     */
    public function test_forgot_password_underline()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/');
            $tag = $browser->driver->findElement(WebDriverBy::linkText('Forgot Your Password?'));
            $this->assertElementStyling(
                $tag,
                'forgot-password-decoration',
                'text-decoration-line',
                'Forgot password link doesn\'t have underline.'
            );
        });
    }

    /**
     * @return void
     *
     * @throws Throwable
     */
    public function test_footer_links_color()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/');
            foreach ($browser->driver->findElements(WebDriverBy::cssSelector('[data-test=footer-link]')) as $tag) {
                $this->checkElementStylingWithStates(
                    $browser,
                    $tag,
                    'color',
                    'link-color',
                    sprintf('Footer link with text "%s"', $tag->getText())
                );
            }
        });
    }

    /**
     * @return void
     *
     * @throws Throwable
     */
    public function test_footer_links_underline()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/');
            foreach ($browser->driver->findElements(WebDriverBy::cssSelector('[data-test=footer-link]')) as $tag) {
                $this->checkElementStylingWithStates(
                    $browser,
                    $tag,
                    'text-decoration-line',
                    'header-link-underline',
                    sprintf('Footer link with text "%s"', $tag->getText())
                );
            }
        });
    }

    /**
     * @return void
     *
     * @throws Throwable
     */
    public function test_checkbox_styling()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/');
            $tag = $browser->driver->findElement(WebDriverBy::cssSelector('[data-test="register-newsletter"]'));
            $this->assertElementStyling(
                $tag,
                'checkbox-border-radius',
                'border-radius',
                'Newsletter checkbox doesn\'t have rounded border'
            );

            $browser->driver->getMouse()->mouseMove($tag->getCoordinates());
            $this->assertElementStylingWithFallbacks(
                $tag,
                'border-color',
                'checkbox-border-color-hover',
                [
                    ['property' => 'accent-color', 'valueKey' => 'checkbox-checked-color'],
                ],
                'Newsletter checkbox doesn\'t have correct hover border-color'
            );

            $tag->click();
            $this->assertElementStylingWithFallbacks(
                $tag,
                'background-color',
                'checkbox-checked-color',
                [
                    ['property' => 'accent-color', 'valueKey' => 'checkbox-checked-color'],
                ],
                'Newsletter checkbox doesn\'t have correct background-color'
            );
        });
    }

    /**
     * @return void
     *
     * @throws Throwable
     */
    public function test_register_section_title()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/');
            $this->assertTrue(
                Str::contains(
                    strtolower($browser->resolver->findOrFail('')->getText()),
                    'create new customer account'
                ),
                'Couldn\'t find text "Create New Customer Account"'
            );
        });
    }

    /**
     * @return void
     *
     * @throws Throwable
     */
    public function test_register_form_titles()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/');
            $this->assertTrue(
                Str::contains(
                    strtolower($browser->resolver->findOrFail('')->getText()),
                    'personal information'
                ),
                'Couldn\'t find text "Personal Information"'
            );
            $this->assertTrue(
                Str::contains(
                    strtolower($browser->resolver->findOrFail('')->getText()),
                    'sign-in information'
                ),
                'Couldn\'t find text "Sign-in Information"'
            );
        });
    }

    /**
     * @return void
     *
     * @throws Throwable
     */
    public function test_footer_copyright()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/');
            $this->assertTrue(
                Str::contains(
                    strtolower($browser->resolver->findOrFail('')->getText()),
                    '© 2023 pineapple ltd.'
                ),
                'Couldn\'t find text "© 2023 Pineapple Ltd."'
            );
        });
    }
}
