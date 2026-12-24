<?php

namespace Stringer;

use Stringer\Interfaces\StringerInterface;

/**
 * Stringer Class.
 */
class Stringer implements StringerInterface
{
    /**
     * Make text capital case.
     *
     * @param string $text
     * @param string $separators
     * @return string
     */
    public function capitalize($text, $separators = " \t\r\n\f\v_-")
    {
        return strtoupper($text);
    }

    /**
     * Make text lower case.
     *
     * @param string $text
     * @return string
     */
    public function lowerize($text)
    {
        return strtolower($text);
    }

    /**
     * Make text title case.
     *
     * @param string $text
     * @param string $separators
     * @return string
     */
    public function titleize($text, $separators = " \t\r\n\f\v_-")
    {
        return ucwords($text, $separators);
    }

    /**
     * Make text snake case.
     *
     * @param string $text
     * @param string $separators
     * @return string
     */
    public function snakeize($text, $separators = " \t\r\n\f\v_-")
    {
        return str_replace(str_split($separators), '_', strtolower($text));
    }

    /**
     * Make text kebab case.
     *
     * @param string $text
     * @param string $separators
     * @return string
     */
    public function kebabize($text, $separators = " \t\r\n\f\v_-")
    {
        return str_replace(str_split($separators), '-', strtolower($text));
    }

    /**
     * Make text camel case.
     *
     * @param string $text
     * @param string $separators
     * @return string
     */
    public function camelize($text, $separators = " \t\r\n\f\v_-")
    {
        return lcfirst(
            str_replace(
                str_split($separators),
                '',
                ucwords($text, $separators)
            )
        );
    }

    /**
     * Make text pascal case.
     *
     * @param string $text
     * @param string $separators
     * @return string
     */
    public function pascalize($text, $separators = " \t\r\n\f\v_-")
    {
        return str_replace(
            str_split($separators),
            '',
            ucwords($text, $separators)
        );
    }

    /**
     * Make text in a non-pascal case.
     *
     * @param string $text
     * @param string $separators
     * @return string
     */
    public function unpascalize($text, $separators = " \t\r\n\f\v_-")
    {
        $_text = '';

        foreach (str_split(str_replace(str_split($separators), '', $text))
            as $letter
        ) {
            if (ctype_upper($letter)) {
                $_text .= '_' . strtolower($letter);
            } else {
                $_text .= $letter;
            }
        }

        return ltrim($_text, '_');
    }

    /**
     * Make text as class name.
     *
     * @param string $text
     * @param string $separators
     * @return string
     */
    public function classilize($text, $separators = " \t\r\n\f\v_-")
    {
        return $this->pascalize($text, $separators);
    }

    /**
     * Make text URL friendly.
     *
     * @param string $text
     * @return string
     */
    public function urlize($text, $separators = " \t\r\n\f\v_-")
    {
        return $this->kebabize($text, $separators);
    }

    /**
     * Make text as SQL table name.
     *
     * @param string $text
     * @param string $separators
     * @return string
     */
    public function tableize($text, $separators = " \t\r\n\f\v_-")
    {
        // unpascalize
        $text = $this->unpascalize($text, $separators);

        // get last word if they are separate
        $parts = explode('_', str_replace(str_split($separators), '_', $text));

        // pluralize that last word
        $plural = $this->pluralize($parts[count($parts) - 1]);
        $text = str_replace($parts[count($parts) - 1], $plural, $text);

        // snakize everything!
        return $this->snakeize($text, $separators);
    }

    /**
     * Make text singular.
     *
     * @param string $text
     * @return string
     */
    public function singularize($text)
    {
        // rules
        $rules = [
            "/(.+)s/i" => "$1"
        ];

        $singular = '';

        foreach ($rules as $case => $rule) {
            if (preg_match($case, $text) !== false) {
                $singular = preg_replace($case, $rule, $text);
            }
        }

        return $singular;
    }

    /**
     * Make text plural.
     *
     * @param string $text
     * @return string
     */
    public function pluralize($text)
    {
        // rules
        $rules = [
            "/^.+(?:ss|s|sh|ch|x)$/i" => "$0es",
            "/(.+)z/i" => "$1zes",
            "/(.+)/i" => "$1s"
        ];

        foreach ($rules as $case => $rule) {
            preg_match($case, $text, $matches);

            if (preg_match($case, $text) !== false) {
                return preg_replace($case, $rule, $text);
            }
        }

        return $text;
    }
}
