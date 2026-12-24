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
        if ($this->uncountable($text)) {
            return $text;
        }

        $irregular = $this->irregular($text, true);

        if ($irregular !== false) {
            return $irregular;
        }

        $rules = [
            "/(quiz)zes$/i"               => "$1",
            "/(matr)ices$/i"              => "$1ix",
            "/(vert|ind)ices$/i"          => "$1ex",
            "/^(ox)en$/i"                 => "$1",
            "/(alias|status)es$/i"        => "$1",
            "/(octop|vir)i$/i"            => "$1us",
            "/(cris|ax|test)es$/i"        => "$1is",
            "/(shoe)s$/i"                 => "$1",
            "/(o)es$/i"                   => "$1",
            "/(bus)es$/i"                 => "$1",
            "/([m|l])ice$/i"              => "$1ouse",
            "/(x|ch|ss|sh)es$/i"          => "$1",
            "/(m)ovies$/i"                => "$1ovie",
            "/(s)eries$/i"                => "$1eries",
            "/([^aeiouy]|qu)ies$/i"       => "$1y",
            "/([lr])ves$/i"               => "$1f",
            "/(tive)s$/i"                 => "$1",
            "/(hive)s$/i"                 => "$1",
            "/([^f])ves$/i"               => "$1fe",
            "/(shea|lea|loa|thie)ves$/i"  => "$1f",
            "/([ti])a$/i"                 => "$1um",
            "/(n)ews$/i"                  => "$1ews",
            "/s$/i"                       => "",
        ];

        foreach ($rules as $case => $rule) {
            preg_match($case, $text, $matches);

            if (preg_match($case, $text)) {
                return preg_replace($case, $rule, $text);
            }
        }

        return $text;
    }

    /**
     * Make text plural.
     *
     * @param string $text
     * @return string
     */
    public function pluralize($text)
    {
        if ($this->uncountable($text)) {
            return $text;
        }

        $irregular = $this->irregular($text);

        if ($irregular !== false) {
            return $irregular;
        }

        $rules = [
            "/(quiz)$/i"                  => "$1zes",
            "/^(ox)$/i"                   => "$1en",
            "/([m|l])ouse$/i"             => "$1ice",
            "/(matr|vert|ind)(ix|ex)$/i"  => "$1ices",
            "/(x|ch|ss|sh)$/i"            => "$1es",
            "/([^aeiouy]|qu)y$/i"         => "$1ies",
            "/(hive)$/i"                  => "$1s",
            "/(?:([^f])fe|([lr])f)$/i"    => "$1$2ves",
            "/(shea|lea|loa|thie)f$/i"    => "$1ves",
            "/sis$/i"                     => "ses",
            "/([ti])um$/i"                => "$1a",
            "/([^aeiou])o$/i"             => "$1oes",
            "/(buffal|tomat)o$/i"         => "$1oes",
            "/(bu)s$/i"                   => "$1ses",
            "/(alias|status)$/i"          => "$1es",
            "/(octop|vir)us$/i"           => "$1i",
            "/(ax|test)is$/i"             => "$1es",
            "/s$/i"                       => "s",
            "/$/i"                        => "s",
        ];

        foreach ($rules as $case => $rule) {
            preg_match($case, $text, $matches);

            if (preg_match($case, $text)) {
                return preg_replace($case, $rule, $text);
            }
        }

        return $text;
    }

    /**
     * Handle irregular singular/pluralize words.
     *
     * @param string $text
     * @param bool $matchPlural
     * @return string|false
     */
    private function irregular($text, $matchPlural = false)
    {
        $words = [
            'man'          => 'men',
            'woman'        => 'women',
            'child'        => 'children',
            'person'       => 'people',
            'people'       => 'people',
            'foot'         => 'feet',
            'tooth'        => 'teeth',
            'goose'        => 'geese',
            'mouse'        => 'mice',
            'louse'        => 'lice',
            'ox'           => 'oxen',
            'die'          => 'dice',
            'cactus'       => 'cacti',
            'fungus'       => 'fungi',
            'nucleus'      => 'nuclei',
            'syllabus'     => 'syllabi',
            'radius'       => 'radii',
            'stimulus'     => 'stimuli',
            'alumnus'      => 'alumni',
            'analysis'     => 'analyses',
            'basis'        => 'bases',
            'crisis'       => 'crises',
            'thesis'       => 'theses',
            'diagnosis'    => 'diagnoses',
            'parenthesis'  => 'parentheses',
            'phenomenon'   => 'phenomena',
            'criterion'    => 'criteria',
            'datum'        => 'data',
            'medium'       => 'media',
            'bacterium'    => 'bacteria',
            'curriculum'   => 'curricula',
            'memorandum'   => 'memoranda',
            'index'        => 'indices',
            'matrix'       => 'matrices',
            'vertex'       => 'vertices',
            'appendix'     => 'appendices',
            'axis'         => 'axes',
            'quiz'         => 'quizzes',
            'wife'         => 'wives',
            'life'         => 'lives',
            'knife'        => 'knives',
            'leaf'         => 'leaves',
            'loaf'         => 'loaves',
            'wolf'         => 'wolves',
            'half'         => 'halves',
            'calf'         => 'calves',
            'self'         => 'selves',
            'shelf'        => 'shelves',
            'thief'        => 'thieves',
            'sheaf'        => 'sheaves',
            'scarf'        => 'scarves',
            'potato'       => 'potatoes',
            'tomato'       => 'tomatoes',
            'hero'         => 'heroes',
            'echo'         => 'echoes',
            'photo'        => 'photos',
            'piano'        => 'pianos',
            'radio'        => 'radios',
            'video'        => 'videos',
            'zoo'          => 'zoos',
        ];

        foreach ($words as $singular => $plural) {
            if ($matchPlural && ($text == $plural)) {
                return $singular;
            } else {
                if ($text == $singular) {
                    return $plural;
                }
            }
        }

        return false;
    }

    /**
     * Handle uncountable words.
     *
     * @param string $text
     * @return bool
     */
    private function uncountable($text)
    {
        $words = [
            'advice',
            'air',
            'anger',
            'art',
            'assistance',
            'baggage',
            'bread',
            'butter',
            'cash',
            'chaos',
            'clothing',
            'coffee',
            'commerce',
            'courage',
            'damage',
            'data',
            'dirt',
            'education',
            'electricity',
            'equipment',
            'evidence',
            'feedback',
            'food',
            'furniture',
            'garbage',
            'gold',
            'happiness',
            'health',
            'homework',
            'honesty',
            'housework',
            'information',
            'intelligence',
            'knowledge',
            'laughter',
            'leisure',
            'literature',
            'luck',
            'machinery',
            'mail',
            'money',
            'music',
            'news',
            'patience',
            'peace',
            'permission',
            'pollution',
            'progress',
            'research',
            'rice',
            'safety',
            'salt',
            'sand',
            'scenery',
            'software',
            'traffic',
            'transportation',
            'travel',
            'trust',
            'violence',
            'water',
            'weather',
            'wealth',
            'work',
            'species',
            'deer',
            'sheep',
            'fish',
        ];

        return (bool) in_array($text, $words);
    }
}
