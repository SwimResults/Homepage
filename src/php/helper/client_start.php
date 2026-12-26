<?php

    require_once("php/helper/api.php");

    class StartClient {
        public static string $API_URL;

        public static function init(): void
        {
            self::$API_URL = getenv("SR_START_URL");
        }

        /** NULL if it is not known */
        public static function getStartCount(): ?int {
            if (!self::$API_URL) return NULL;
            return Api::get(self::$API_URL, "/start/amount") ?: NULL;
        }



    }

    StartClient::init();