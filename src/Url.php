<?php

namespace Ltj\OpenAi;

class Url
{
    public const ORIGIN = 'https://api.openai.com';
    public const OPEN_AI_URL = self::ORIGIN;

    /**
     * @param
     * @return string
     */
    public static function chatUrl(): string
    {
        return self::OPEN_AI_URL . "/chat/completions";
    }
}
