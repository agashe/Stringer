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
     * @return string
     */
    public function capitalize(string $text): string;

    /**
     * Make text lower case.
     *
     * @param string $text
     * @return string
     */
    public function lowerize(string $text): string;

    /**
     * Make text title case.
     *
     * @param string $text
     * @return string
     */
    public function titleize(string $text): string;

    /**
     * Make text snake case.
     *
     * @param string $text
     * @return string
     */
    public function snakeize(string $text): string;

    /**
     * Make text kebab case.
     *
     * @param string $text
     * @return string
     */
    public function kebabize(string $text): string;

    /**
     * Make text camel case.
     *
     * @param string $text
     * @return string
     */
    public function camelize(string $text): string;

    /**
     * Make text pascal case.
     *
     * @param string $text
     * @return string
     */
    public function pascalize(string $text): string;

    /**
     * Make text in a non-pascal case.
     *
     * @param string $text
     * @return string
     */
    public function unpascalize(string $text): string;

    /**
     * Make text as class name.
     *
     * @param string $text
     * @return string
     */
    public function classilize(string $text): string;

    /**
     * Make text URL friendly.
     *
     * @return string
     */
    public function urlize(string $text): string;

    /**
     * Make text as SQL table name.
     *
     * @param string $text
     * @return string
     */
    public function tableize(string $text): string;

    /**
     * Make text singular.
     *
     * @param string $text
     * @return string
     */
    public function singularize(string $text): string;

    /**
     * Make text plural.
     *
     * @param string $text
     * @return string
     */
    public function pluralize(string $text): string;
}
