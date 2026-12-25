<?php

    require_once("php/helper/api.php");

    class MeetingClient {
        public static string $API_URL;

        public static function init(): void
        {
            self::$API_URL = getenv("SR_MEETING_URL");
        }

        /** NULL if it is not known */
        public static function getMeetingCount(): ?int {
            return count(self::getMeetings()) ?: NULL;
        }

        public static function getMeetings() {
            if (!self::$API_URL) return array();
            $data = Api::get(self::$API_URL, "/meeting");
            if ($data) return $data;
            return array();
        }



    }

    MeetingClient::init();