<?php

    require_once("php/helper/api.php");

    class AthleteClient {
        public static string $API_URL;

        public static function init(): void
        {
            self::$API_URL = getenv("SR_ATHLETE_URL");
        }

        /** NULL if it is not known */
        public static function getAthleteCount(): ?int {
            if (!self::$API_URL) return NULL;
            return Api::get(self::$API_URL, "/athlete/amount") ?: NULL;
        }



    }

    AthleteClient::init();