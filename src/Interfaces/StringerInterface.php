<?php

namespace Stringer\Interfaces;

/**
 * Stringer Interface.
 */
interface StringerInterface
{
    /**
     * Make text capital case.
     *
     * @param string $text
     * @param string $separators
     * @return string
     */
    public function capitalize($text, $separators = " \t\r\n\f\v_-");

    /**
     * Make text lower case.
     *
     * @param string $text
     * @return string
     */
    public function lowerize($text);

    /**
     * Make text title case.
     *
     * @param string $text
     * @param string $separators
     * @return string
     */
    public function titleize($text, $separators = " \t\r\n\f\v_-");

    /**
     * Make text snake case.
     *
     * @param string $text
     * @param string $separators
     * @return string
     */
    public function snakeize($text, $separators = " \t\r\n\f\v_-");

    /**
     * Make text kebab case.
     *
     * @param string $text
     * @param string $separators
     * @return string
     */
    public function kebabize($text, $separators = " \t\r\n\f\v_-");

    /**
     * Make text camel case.
     *
     * @param string $text
     * @param string $separators
     * @return string
     */
    public function camelize($text, $separators = " \t\r\n\f\v_-");

    /**
     * Make text pascal case.
     *
     * @param string $text
     * @param string $separators
     * @return string
     */
    public function pascalize($text, $separators = " \t\r\n\f\v_-");

    /**
     * Make text in a non-pascal case.
     *
     * @param string $text
     * @param string $separators
     * @return string
     */
    public function unpascalize($text, $separators = " \t\r\n\f\v_-");

    /**
     * Make text as class name.
     *
     * @param string $text
     * @param string $separators
     * @return string
     */
    public function classilize($text, $separators = " \t\r\n\f\v_-");

    /**
     * Make text URL friendly.
     *
     * @param string $text
     * @return string
     */
    public function urlize($text, $separators = " \t\r\n\f\v_-");

    /**
     * Make text as SQL table name.
     *
     * @param string $text
     * @param string $separators
     * @return string
     */
    public function tableize($text, $separators = " \t\r\n\f\v_-");

    /**
     * Make text singular.
     *
     * @param string $text
     * @return string
     */
    public function singularize($text);

    /**
     * Make text plural.
     *
     * @param string $text
     * @return string
     */
    public function pluralize($text);
}
