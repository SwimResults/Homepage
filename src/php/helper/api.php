<?php

    /**
     * Reads JSON from other services and keeps the last answer in a file, so a slow or unreachable service doesn't slow
     * down every page view:
     * - younger than $max_age seconds: the stored answer is used without a request
     * - request fails: the last good answer is used, however old, and there is no new try for RETRY_AFTER seconds
     */
    class Api {
        private const RETRY_AFTER = 60;

        private static array $loaded = array();

        /** The decoded answer, or FALSE if there is none. */
        public static function get($url, $path, int $max_age = 300, array $options = array()) {
            $address = $url.$path;
            if (!array_key_exists($address, self::$loaded)) {
                self::$loaded[$address] = self::load($address, $max_age, $options);
            }
            return self::$loaded[$address];
        }

        private static function load(string $address, int $max_age, array $options) {
            $file = sys_get_temp_dir()."/sr-homepage-".md5($address).".json";
            $failed_file = $file.".failed";

            $stored = is_file($file) ? json_decode(file_get_contents($file), TRUE) : NULL;
            if ($stored !== NULL && time() - filemtime($file) < $max_age) return $stored;
            if (is_file($failed_file) && time() - filemtime($failed_file) < self::RETRY_AFTER) return $stored ?? FALSE;

            $data = self::request($address, $options);
            if ($data === NULL) {
                touch($failed_file);
                return $stored ?? FALSE;
            }

            // write and rename, so no other request reads half a file
            $new_file = tempnam(sys_get_temp_dir(), "sr-homepage-");
            file_put_contents($new_file, json_encode($data));
            rename($new_file, $file);
            return $data;
        }

        private static function request(string $address, array $options) {
            $curl = curl_init();

            curl_setopt($curl, CURLOPT_URL, $address);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_TIMEOUT, 1); //timeout in seconds
            curl_setopt_array($curl, $options);

            $response = curl_exec($curl);
            $code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            if ($response === FALSE || $code < 200 || $code >= 300) return NULL;

            return json_decode($response, TRUE);
        }
    }
