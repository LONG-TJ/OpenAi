<?php

namespace ltj\openai;

class Url
{
    public const ORIGIN = 'https://api.openai.com';
    public const OPEN_AI_URL = self::ORIGIN;

    /**
     * @param
     * @return string
     */
    public static function chatCompletionsUrl(): string
    {
        return self::OPEN_AI_URL . "/chat/completions";
    }

    public static function contextCreateUrl(): string
    {
        return self::OPEN_AI_URL . "/context/create";
    }

    public static function contextChatCompletionsUrl(): string
    {
        return self::OPEN_AI_URL . "/context/chat/completions";
    }
}
