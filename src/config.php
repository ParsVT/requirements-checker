<?php
/*
 * ParsVT Requirements Checker
 * Copyright (C) 2026 ParsVT. Developers: Hamid Rabiei, Mohammad Hadadpour.
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published
 * by the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

class ParsVT_Check_Requirements {
    public static $displayCapacity = true;
    // Kept in sync with ParsVT_Configuration_Model::$latest_ioncube.
    public static $latest_ioncube = "15.5.1";
    public static $yes = '<svg viewBox="0 0 448 512" class="check" aria-hidden="true" focusable="false"><use href="#icon-check" xlink:href="#icon-check"></use></svg>';
    public static $no = '<svg viewBox="0 0 384 512" class="xmark" aria-hidden="true" focusable="false"><use href="#icon-xmark" xlink:href="#icon-xmark"></use></svg>';

    // ParsVT-supported PHP range, validated by the PHP row below (the
    // ParsVT Configuration model's max is 8.3.38). The checker code itself
    // is kept within PHP 5.6 syntax/functions so it also *runs* unchanged
    // on newer PHP versions (8.4, 8.5, 8.6, ...) when used to inspect such
    // a server — it will then correctly report the PHP version as outside
    // the ParsVT-supported range instead of silently passing it.
    private static $phpMin = "5.6.0";
    private static $phpMax = "8.3.38";

    /*
    List of libraries.
    @var array
    */

    public static $library = [
        "IMAP" => [
            "type" => "f",
            "name" => "imap_open",
            "mandatory" => true,
        ],
        "Zlib" => [
            "type" => "f",
            "name" => "gzinflate",
            "mandatory" => true,
        ],
        "OpenSSL" => [
            "type" => "e",
            "name" => "openssl",
            "mandatory" => true,
        ],
        "cURL" => [
            "type" => "e",
            "name" => "curl",
            "mandatory" => true,
        ],
        "GD" => [
            "type" => "e",
            "name" => "gd",
            "mandatory" => true,
        ],
        "XML" => [
            "type" => "e",
            "name" => "xml",
            "mandatory" => true,
        ],
        "JSON" => [
            "type" => "e",
            "name" => "json",
            "mandatory" => true,
        ],
        "Session" => [
            "type" => "e",
            "name" => "session",
            "mandatory" => true,
        ],
        "DOM" => [
            "type" => "e",
            "name" => "dom",
            "mandatory" => true,
        ],
        "Zip" => [
            "type" => "e",
            "name" => "zip",
            "mandatory" => true,
        ],
        "Multibyte" => [
            "type" => "e",
            "name" => "mbstring",
            "mandatory" => true,
        ],
        "SOAP" => [
            "type" => "e",
            "name" => "soap",
            "mandatory" => true,
        ],
        "Fileinfo" => [
            "type" => "e",
            "name" => "fileinfo",
            "mandatory" => true,
        ],
        "iconv" => [
            "type" => "e",
            "name" => "iconv",
            "mandatory" => true,
        ],
        "Exif" => [
            "type" => "f",
            "name" => "exif_read_data",
            "mandatory" => false,
        ],
        "LDAP" => [
            "type" => "f",
            "name" => "ldap_connect",
            "mandatory" => false,
        ],
        "Sockets" => [
            "type" => "f",
            "name" => "fsockopen",
            "mandatory" => false,
        ],
    ];

    private static function getStabilitIniConf() {
        // Aligned with ParsVT_Configuration_Model::getStabilitIniConf():
        // execution/input/socket timeouts are always recommended at 600.
        $time_limit = 600;

        // Recommended PHP series follows the current PHP version, exactly as
        // in the Configuration model. validatePhp() separately enforces the
        // ParsVT-supported range [phpMin, phpMax] (5.6.0 – 8.3.38), so a
        // server running PHP 8.4+ is reported as unsupported even though
        // this checker itself runs fine there.
        if (version_compare(PHP_VERSION, "5.6.0") >= 0 && version_compare(PHP_VERSION, "7.4.33") <= 0) {
            $phpRecommended = "7.4.x";
        } elseif (version_compare(PHP_VERSION, "7.4.33") > 0) {
            $phpRecommended = "8.3.x";
        } else {
            $phpRecommended = "5.6.x";
        }

        $directiveValues = [
            "PHP" => [
                "recommended" => $phpRecommended,
                "help" => "LBL_PHP_HELP_TEXT",
                "fn" => "validatePhp",
                "max" => self::$phpMax,
            ],
            "ionCube loader" => [
                "recommended" => self::$latest_ioncube,
                "help" => "LBL_IONCUBE_HELP_TEXT",
                "fn" => "validateIonCube",
            ],
            "Encoder version" => [
                "recommended" => false,
                "help" => "LBL_INSTALLED_VERSION_HELP_TEXT",
                "fn" => "validateIonCubeInstalledVersion",
            ],
            "error_reporting" => [
                "recommended" => "E_ALL & ~E_WARNING & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT",
                "help" => "LBL_ERROR_REPORTING_HELP_TEXT",
                "fn" => "validateErrorReporting",
            ],
            "output_buffering" => [
                "recommended" => "4096",
                "help" => "LBL_OUTPUT_BUFFERING_HELP_TEXT",
                "fn" => "validateOnOffInt",
            ],
            "max_execution_time" => [
                "recommended" => $time_limit,
                "help" => "LBL_MAX_EXECUTION_TIME_HELP_TEXT",
                "fn" => "validateGreater",
            ],
            "max_input_time" => [
                "recommended" => $time_limit,
                "help" => "LBL_MAX_INPUT_TIME_HELP_TEXT",
                "fn" => "validateGreater",
            ],
            "default_socket_timeout" => [
                "recommended" => $time_limit,
                "help" => "LBL_DEFAULT_SOCKET_TIMEOUT_HELP_TEXT",
                "fn" => "validateGreater",
            ],
            "memory_limit" => [
                "recommended" => "512 MB",
                "help" => "LBL_MEMORY_LIMIT_HELP_TEXT",
                "fn" => "validateGreaterMb",
            ],
            "log_errors" => [
                "recommended" => "On",
                "help" => "LBL_LOG_ERRORS_HELP_TEXT",
                "fn" => "validateOnOff",
            ],
            "file_uploads" => [
                "recommended" => "On",
                "help" => "LBL_FILE_UPLOADS_HELP_TEXT",
                "fn" => "validateOnOff",
            ],
            "short_open_tag" => [
                "recommended" => "On",
                "help" => "LBL_SHORT_OPEN_TAG_HELP_TEXT",
                "fn" => "validateOnOff",
            ],
            "post_max_size" => [
                "recommended" => "128 MB",
                "help" => "LBL_POST_MAX_SIZE_HELP_TEXT",
                "fn" => "validateGreaterMb",
            ],
            "upload_max_filesize" => [
                "recommended" => "128 MB",
                "help" => "LBL_UPLOAD_MAX_FILESIZE_HELP_TEXT",
                "fn" => "validateGreaterMb",
            ],
            "max_input_vars" => [
                "recommended" => "10000",
                "help" => "LBL_MAX_INPUT_VARS_HELP_TEXT",
                "fn" => "validateGreater",
            ],
            "zlib.output_compression" => [
                "recommended" => "Off",
                "help" => "LBL_ZLIB_OUTPUT_COMPRESSION_HELP_TEXT",
                "fn" => "validateOnOff",
            ],
            "session.auto_start" => [
                "recommended" => "Off",
                "help" => "LBL_SESSION_AUTO_START_HELP_TEXT",
                "fn" => "validateOnOff",
            ],
            "session.gc_maxlifetime" => [
                "recommended" => "21600",
                "help" => "LBL_SESSION_GC_MAXLIFETIME_HELP_TEXT",
                "fn" => "validateGreater",
            ],
            "session.gc_divisor" => [
                "recommended" => "1000",
                "help" => "LBL_SESSION_GC_DIVISOR_HELP_TEXT",
                "fn" => "validateGreater",
            ],
            "session.gc_probability" => [
                "recommended" => "1",
                "help" => "LBL_SESSION_GC_PROBABILITY_HELP_TEXT",
                "fn" => "validateEqual",
            ],
            "mbstring.func_overload" => [
                "recommended" => "Off",
                "help" => "LBL_MBSTRING_FUNC_OVERLOAD_HELP_TEXT",
                "fn" => "validateOnOff",
            ], //Roundcube
            "date.timezone" => [
                "recommended" => false,
                "fn" => "validateTimezone",
            ], //Roundcube
            "allow_url_fopen" => [
                "recommended" => "On",
                "help" => "LBL_ALLOW_URL_FOPEN_HELP_TEXT",
                "fn" => "validateOnOff",
            ], //Roundcube
            "disable_functions" => [
                "recommended" => "",
                "help" => "LBL_DISABLE_FUNCTION_HELP_TEXT",
                "fn" => "validateDisableFunctions",
            ], //Roundcube
        ];
        if (extension_loaded("suhosin")) {
            $directiveValues["suhosin.session.encrypt"] = [
                "recommended" => "Off",
                "fn" => "validateOnOff",
            ]; //Roundcube
            $directiveValues["suhosin.request.max_vars"] = [
                "recommended" => "5000",
                "fn" => "validateGreater",
            ];
            $directiveValues["suhosin.post.max_vars"] = [
                "recommended" => "5000",
                "fn" => "validateGreater",
            ];
            $directiveValues["suhosin.post.max_value_length"] = [
                "recommended" => "1500000",
                "fn" => "validateGreater",
            ];
        }
        return $directiveValues;
    }

    public static function getLibrary() {
        foreach (static::$library as $k => $v) {
            $status = false;
            if ($v["type"] == "f") {
                $status = function_exists($v["name"]);
            } elseif ($v["type"] == "e") {
                $status = extension_loaded($v["name"]);
            }
            static::$library[$k]["status"] = $status ? "Yes" : "No";
        }
        return static::$library;
    }

    /*
    @param $onlyError
    @return array
    */

    public static function getStabilityConf($onlyError = false) {
        $ini = static::getPhpIniConf();
        $conf = static::getStabilitIniConf();
        foreach ($conf as $key => &$value) {
            // Synthetic keys (PHP, ionCube loader, Encoder version) are not
            // present in ini_get_all(); missing directives (e.g.
            // mbstring.func_overload, removed in PHP 8) fall back to "".
            $value["current"] = isset($ini[$key]) ? $ini[$key] : "";
            if (isset($value["fn"])) {
                $value = call_user_func_array([__CLASS__, $value["fn"]], [$value, false]);
                unset($value["fn"]);
            }
        }
        unset($value);
        if ($onlyError) {
            foreach ($conf as $key => $value) {
                if (empty($value["incorrect"])) {
                    unset($conf[$key]);
                }
            }
        }
        return $conf;
    }

    public static function isHttpsRequest() {
        if (isset($_SERVER["HTTPS"]) && !in_array(strtolower((string)$_SERVER["HTTPS"]), ["", "0", "off", "false"], true)) {
            return true;
        }
        if (isset($_SERVER["SERVER_PORT"]) && (int)$_SERVER["SERVER_PORT"] === 443) {
            return true;
        }
        if (!empty($_SERVER["HTTP_X_FORWARDED_PROTO"])) {
            $proto = strtolower(trim((string)explode(",", (string)$_SERVER["HTTP_X_FORWARDED_PROTO"])[0]));
            return $proto === "https";
        }
        return false;
    }

    private static function iniBoolValue($val) {
        if (is_bool($val)) {
            return $val;
        }
        if ($val === null) {
            return false;
        }
        if (is_numeric($val)) {
            return (float)$val != 0.0;
        }
        $text = strtolower(trim((string)$val));
        if (in_array($text, ["on", "true", "yes", "1"], true)) {
            return true;
        }
        if (in_array($text, ["off", "false", "no", "0", ""], true)) {
            return false;
        }
        return (bool)$text;
    }

    /*
    Fetch this script's own HTTP response headers with an isolated stream
    context and a probe flag, so the probe request does not recurse.
    Returns an array with UPPERCASE keys, or null when the headers are
    unavailable (CLI, invalid Host, non-2xx/3xx status, TLS failure).
    */

    private static function fetchOwnHeaders() {
        if (isset($_GET["__parsvt_headers_probe"])) {
            return [];
        }
        // The built-in CLI server is single-threaded on Windows: a probe
        // request would only queue behind this one and burn the timeout.
        if (PHP_SAPI === "cli-server") {
            return null;
        }
        $host = isset($_SERVER["HTTP_HOST"]) ? $_SERVER["HTTP_HOST"] : "";
        $scriptName = isset($_SERVER["SCRIPT_NAME"]) ? $_SERVER["SCRIPT_NAME"] : "";
        if ($host === "" || $scriptName === "") {
            return null;
        }
        // The Host header is client-controlled; only accept a plain host,
        // an IPv4/hostname, or a bracketed IPv6 literal, each with an optional
        // port, so the probe can never turn into a request to an arbitrary URL.
        if (!preg_match('/^(\[[0-9A-Fa-f:]+\]|[A-Za-z0-9.\-]+)(:[0-9]{1,5})?$/', $host)) {
            return null;
        }
        if ($scriptName[0] !== "/") {
            $scriptName = "/" . $scriptName;
        }
        $scheme = self::isHttpsRequest() ? "https" : "http";
        $url = $scheme . "://" . $host . $scriptName . "?__parsvt_headers_probe=1";
        $makeContext = function ($verify) {
            return stream_context_create([
                "http" => [
                    "timeout" => 3,
                    "follow_location" => 0,
                    "ignore_errors" => true,
                ],
                "ssl" => [
                    "verify_peer" => $verify,
                    "verify_peer_name" => $verify,
                ],
            ]);
        };
        $rqheaders = @get_headers($url, 1, $makeContext(true));
        if ($rqheaders === false && strpos($url, "https://") === 0) {
            // Self-signed/local certificates are common on the servers this
            // tool inspects; retry once without verification for this probe
            // only (the global default context is never touched).
            $rqheaders = @get_headers($url, 1, $makeContext(false));
        }
        if (!$rqheaders || !isset($rqheaders[0]) || !is_string($rqheaders[0])) {
            return null;
        }
        if (!preg_match('#^HTTP/\d\.\d\s+[23]\d\d\b#', $rqheaders[0])) {
            return null;
        }
        $headers = [];
        foreach (array_change_key_case($rqheaders, CASE_UPPER) as $name => $value) {
            if (is_numeric($name)) {
                continue;
            }
            if (is_array($value)) {
                $value = (string)end($value);
            }
            $headers[$name] = trim((string)$value);
        }
        return $headers;
    }

    /*
    @param $onlyError
    @return array
    */

    public static function getSecurityConf($onlyError = false) {
        // The entry scripts turn display_errors off to keep the page clean;
        // report the value captured before that override when available.
        $displayErrors = isset($GLOBALS["PARSVT_CHECKER_ORIGINAL_DISPLAY_ERRORS"]) ? $GLOBALS["PARSVT_CHECKER_ORIGINAL_DISPLAY_ERRORS"] : ini_get("display_errors");
        $isHttps = self::isHttpsRequest();
        $directiveValues = [
            "display_errors" => [
                "recommended" => "Off",
                "help" => "LBL_DISPLAY_ERRORS_HELP_TEXT",
                "current" => static::getFlag($displayErrors),
                "status" => self::iniBoolValue($displayErrors),
            ],
            "HTTPS" => [
                "recommended" => "On",
                "help" => "LBL_HTTPS_HELP_TEXT",
                "current" => static::getFlag($isHttps),
                "status" => !$isHttps,
            ],
            "session.use_strict_mode" => [
                "recommended" => "On",
                "help" => "LBL_SESSION_USE_STRICT_MODE_HELP_TEXT",
                "current" => static::getFlag(ini_get("session.use_strict_mode")),
                "status" => !self::iniBoolValue(ini_get("session.use_strict_mode")),
            ],
            "session.use_trans_sid" => [
                "recommended" => "Off",
                "help" => "LBL_SESSION_USE_TRANS_SID_HELP_TEXT",
                "current" => static::getFlag(ini_get("session.use_trans_sid")),
                "status" => self::iniBoolValue(ini_get("session.use_trans_sid")),
            ],
            "session.cookie_httponly" => [
                "recommended" => "On",
                "help" => "LBL_SESSION_COOKIE_HTTPONLY_HELP_TEXT",
                "current" => static::getFlag(ini_get("session.cookie_httponly")),
                "status" => !self::iniBoolValue(ini_get("session.cookie_httponly")),
            ],
            "session.use_only_cookies" => [
                "recommended" => "On",
                "help" => "LBL_SESSION_USE_ONLY_COOKIES_HELP_TEXT",
                "current" => static::getFlag(ini_get("session.use_only_cookies")),
                "status" => !self::iniBoolValue(ini_get("session.use_only_cookies")),
            ],
            "expose_php" => [
                "recommended" => "Off",
                "help" => "LBL_EXPOSE_PHP_HELP_TEXT",
                "current" => static::getFlag(ini_get("expose_php")),
                "status" => self::iniBoolValue(ini_get("expose_php")),
            ],
            "session.cookie_secure" => [
                "recommended" => $isHttps ? "On" : "Off",
                "help" => "LBL_SESSION_COOKIE_SECURE_HELP_TEXT",
                "current" => static::getFlag(ini_get("session.cookie_secure")),
                "status" => $isHttps ? !self::iniBoolValue(ini_get("session.cookie_secure")) : self::iniBoolValue(ini_get("session.cookie_secure")),
            ],
            "Header: X-Frame-Options" => [
                "recommended" => "SAMEORIGIN",
                "help" => "LBL_HEADER_X_FRAME_OPTIONS_HELP_TEXT",
                "current" => "?",
            ],
            "Header: X-XSS-Protection" => [
                "recommended" => "1; mode=block",
                "help" => "LBL_HEADER_X_XSS_PROTECTION_HELP_TEXT",
                "current" => "?",
            ],
            "Header: X-Content-Type-Options" => [
                "recommended" => "nosniff",
                "help" => "LBL_HEADER_X_CONTENT_TYPE_OPTIONS_HELP_TEXT",
                "current" => "?",
            ],
            "Header: X-Robots-Tag" => [
                "recommended" => "none",
                "help" => "LBL_HEADER_X_ROBOTS_TAG_HELP_TEXT",
                "current" => "?",
            ],
            "Header: X-Permitted-Cross-Domain-Policies" => [
                "recommended" => "none",
                "help" => "LBL_HEADER_X_PERMITTED_CROSS_DOMAIN_POLICIES_HELP_TEXT",
                "current" => "?",
            ],
            "Header: X-Powered-By" => [
                "recommended" => "",
                "help" => "LBL_HEADER_X_POWERED_BY_HELP_TEXT",
                "current" => "?",
            ],
            "Header: Server" => [
                "recommended" => "",
                "help" => "LBL_HEADER_SERVER_HELP_TEXT",
                "current" => "?",
            ],
            "Header: Expect-CT" => [
                "recommended" => "enforce; max-age=3600",
                "help" => "LBL_HEADER_EXPECT_CT_HELP_TEXT",
                "current" => "?",
            ],
            "Header: Referrer-Policy" => [
                "recommended" => "same-origin",
                "help" => "LBL_HEADER_REFERRER_POLICY_HELP_TEXT",
                "current" => "?",
            ],
            "Header: Strict-Transport-Security" => [
                "recommended" => "max-age=31536000; includeSubDomains; preload",
                "help" => "LBL_HEADER_STRICT_TRANSPORT_SECURITY_HELP_TEXT",
                "current" => "?",
            ],
        ];

        $headers = self::fetchOwnHeaders();
        if ($headers === null) {
            // Headers could not be observed (CLI, TLS failure, ...): hide the
            // header rows instead of reporting them as missing/failing.
            foreach (array_keys($directiveValues) as $key) {
                if (strpos($key, "Header: ") === 0) {
                    unset($directiveValues[$key]);
                }
            }
        } else {
            $headerChecks = [
                "X-FRAME-OPTIONS" => ["Header: X-Frame-Options", "sameorigin"],
                "X-XSS-PROTECTION" => ["Header: X-XSS-Protection", "1; mode=block"],
                "X-CONTENT-TYPE-OPTIONS" => ["Header: X-Content-Type-Options", "nosniff"],
                "X-ROBOTS-TAG" => ["Header: X-Robots-Tag", "none"],
                "X-PERMITTED-CROSS-DOMAIN-POLICIES" => ["Header: X-Permitted-Cross-Domain-Policies", "none"],
                "X-POWERED-BY" => ["Header: X-Powered-By", ""],
                "SERVER" => ["Header: Server", ""],
                "REFERRER-POLICY" => ["Header: Referrer-Policy", "same-origin"],
                "EXPECT-CT" => ["Header: Expect-CT", "enforce; max-age=3600"],
                "STRICT-TRANSPORT-SECURITY" => ["Header: Strict-Transport-Security", "max-age=31536000; includesubdomains; preload"],
            ];
            foreach ($headerChecks as $headerName => $check) {
                list($directiveKey, $expected) = $check;
                if ($headerName === "STRICT-TRANSPORT-SECURITY" && !$isHttps && !isset($headers[$headerName])) {
                    // HSTS is only meaningful (and only honored) over HTTPS;
                    // flagging it on a plain-HTTP deployment is noise. The
                    // HTTPS row above already reports the missing TLS.
                    $directiveValues[$directiveKey]["current"] = "(requires HTTPS)";
                    $directiveValues[$directiveKey]["status"] = false;
                } elseif (isset($headers[$headerName])) {
                    $current = $headers[$headerName];
                    $directiveValues[$directiveKey]["current"] = $current;
                    $directiveValues[$directiveKey]["status"] = strtolower(trim($current)) !== $expected;
                } elseif ($expected === "") {
                    $directiveValues[$directiveKey]["current"] = "(absent)";
                    $directiveValues[$directiveKey]["status"] = false;
                } else {
                    $directiveValues[$directiveKey]["current"] = "(missing)";
                    $directiveValues[$directiveKey]["status"] = true;
                }
            }
        }

        if ($onlyError) {
            foreach ($directiveValues as $key => $value) {
                if (empty($value["status"])) {
                    unset($directiveValues[$key]);
                }
            }
        }
        return $directiveValues;
    }

    /*
    Connect to MySQL without leaking exceptions (PHP 8.1+ mysqli throws by
    default) and with a sane connect timeout.
    @return array [bool $success, mysqli|null $connection, string $error]
    */

    public static function connectDatabase($hostname, $username, $password, $database) {
        if (!extension_loaded("mysqli")) {
            return [false, null, "The mysqli extension is not loaded."];
        }
        mysqli_report(MYSQLI_REPORT_OFF);
        $host = trim((string)$hostname);
        $port = null;
        // Accept "host:port" and "[ipv6]:port" as entered in the form or in
        // vtiger's db_server setting; mysqli itself does not parse the port.
        if (preg_match('/^\[([^\]]+)\]:([0-9]{1,5})$/', $host, $m)) {
            $host = $m[1];
            $port = (int)$m[2];
        } elseif (substr_count($host, ":") === 1 && preg_match('/^(.+):([0-9]{1,5})$/', $host, $m)) {
            $host = $m[1];
            $port = (int)$m[2];
        }
        $con = mysqli_init();
        if ($con) {
            $con->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);
            if (@$con->real_connect($host, (string)$username, (string)$password, (string)$database, $port)) {
                @$con->set_charset("utf8mb4");
                return [true, $con, ""];
            }
            $error = $con->connect_error ? (string)$con->connect_error : "Unknown connection error.";
            $con->close();
            return [false, null, $error];
        }
        return [false, null, (string)mysqli_connect_error()];
    }

    public static function GetDBStatus($con) {
        $database = (string)(isset($_SESSION["database"]) ? $_SESSION["database"] : "");
        $default_collation_name = "Unknown";
        $default_character_set_name = "";
        $stmt = @mysqli_prepare($con, "SELECT default_collation_name, default_character_set_name FROM information_schema.SCHEMATA WHERE schema_name = ?");
        if (!$stmt) {
            return [true, "Unknown"];
        }
        $stmt->bind_param("s", $database);
        if (!$stmt->execute()) {
            $stmt->close();
            return [true, "Unknown"];
        }
        // get_result() needs mysqlnd, which is not guaranteed on PHP 5.6
        // setups; fall back to bind_result() there.
        if (method_exists($stmt, "get_result")) {
            $result = $stmt->get_result();
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $default_collation_name = (string)$row["default_collation_name"];
                    $default_character_set_name = (string)$row["default_character_set_name"];
                }
                $result->free();
            }
        } else {
            $boundCollation = null;
            $boundCharset = null;
            $stmt->bind_result($boundCollation, $boundCharset);
            while ($stmt->fetch()) {
                $default_collation_name = (string)$boundCollation;
                $default_character_set_name = (string)$boundCharset;
            }
        }
        $stmt->close();
        if ($default_character_set_name === "") {
            return [true, "Unknown"];
        }
        if (in_array($default_character_set_name, ["utf8", "utf8mb3", "utf8mb4"]) && in_array($default_collation_name, ["utf8_general_ci", "utf8_unicode_ci", "utf8_persian_ci", "utf8mb3_general_ci", "utf8mb3_unicode_ci", "utf8mb3_persian_ci", "utf8mb4_general_ci", "utf8mb4_unicode_ci", "utf8mb4_persian_ci"])) {
            return [false, $default_collation_name];
        } elseif ($default_character_set_name == "utf8mb4") {
            return [false, $default_collation_name];
        } else {
            return [true, $default_collation_name];
        }
    }

    /*
    @param type $onlyError
    @return bool
    */

    public static function getDbConf($con, $onlyError = false) {
        $dbstatus = self::GetDBStatus($con);
        // mysqli::stat() is a method, not a property (the old code, copied
        // from the PearDatabase-based model, read it as a property and
        // raised "Undefined property: mysqli::$stat" on PHP 8).
        $serverStat = method_exists($con, "stat") ? @$con->stat() : "";
        if (!is_string($serverStat)) {
            $serverStat = "";
        }
        $directiveValues = [
            "Database engine" => [
                "recommended" => false,
                "current" => "mysql",
                "help" => "LBL_DB_DRIVER_HELP_TEXT",
            ],
            "Engine version" => [
                "recommended" => false,
                "current" => $con->server_info,
            ],
            "Client version" => [
                "recommended" => false,
                "current" => $con->client_info,
            ],
            "Connection status" => [
                "recommended" => false,
                "current" => $con->host_info,
            ],
            "Server information" => [
                "recommended" => false,
                "current" => $serverStat,
            ],
            "Database collation" => [
                "recommended" => "utf8mb4_unicode_ci",
                "current" => $dbstatus[1],
                "status" => $dbstatus[0],
            ],
        ];
        if ($serverStat === "") {
            unset($directiveValues["Server information"]);
        }
        $directiveValues = array_merge($directiveValues, [
            "innodb_lock_wait_timeout" => [
                "recommended" => "600",
                "help" => "LBL_INNODB_LOCK_WAIT_TIMEOUT_HELP_TEXT",
            ],
            "wait_timeout" => [
                "recommended" => "600",
                "help" => "LBL_WAIT_TIMEOUT_HELP_TEXT",
            ],
            "interactive_timeout" => [
                "recommended" => "600",
                "help" => "LBL_INTERACTIVE_TIMEOUT_HELP_TEXT",
            ],
            "sql_mode" => [
                "recommended" => "NO_ENGINE_SUBSTITUTION",
                "help" => "LBL_SQL_MODE_HELP_TEXT",
            ],
            "log_bin_trust_function_creators" => [
                "recommended" => "On",
                "help" => "LBL_LOG_BIN_TRUST_FUNCTION_CREATORS_HELP_TEXT",
            ],
            "max_allowed_packet" => [
                "recommended" => "16 MB",
                "help" => "LBL_MAX_ALLOWED_PACKET_HELP_TEXT",
            ],
            "log_error" => [
                "recommended" => false,
            ],
            "max_connections" => [
                "recommended" => false,
            ],
            "thread_cache_size" => [
                "recommended" => false,
            ],
            "key_buffer_size" => [
                "recommended" => false,
            ],
            "query_cache_size" => [
                "recommended" => false,
            ],
            "tmp_table_size" => [
                "recommended" => false,
            ],
            "max_heap_table_size" => [
                "recommended" => false,
            ],
            "innodb_file_per_table" => [
                "recommended" => "On",
                "help" => "LBL_INNODB_FILE_PER_TABLE_HELP_TEXT",
            ],
            "innodb_stats_on_metadata" => [
                "recommended" => "Off",
                "help" => "LBL_INNODB_STATS_ON_METADATA_HELP_TEXT",
            ],
            "innodb_buffer_pool_instances" => [
                "recommended" => false,
            ],
            "innodb_buffer_pool_size" => [
                "recommended" => false,
            ],
            "innodb_log_file_size" => [
                "recommended" => false,
            ],
            "innodb_io_capacity_max" => [
                "recommended" => false,
            ],
        ]);
        $conf = [];
        // Only fetch the variables this report actually uses instead of the
        // full SHOW VARIABLES output (hundreds of rows on modern servers).
        $wantedVars = ["max_allowed_packet", "key_buffer_size", "query_cache_size", "tmp_table_size", "max_heap_table_size", "innodb_buffer_pool_size", "innodb_log_file_size", "innodb_lock_wait_timeout", "wait_timeout", "interactive_timeout", "sql_mode", "log_error", "max_connections", "thread_cache_size", "innodb_buffer_pool_instances", "innodb_io_capacity_max", "innodb_file_per_table", "innodb_stats_on_metadata", "tx_isolation", "transaction_isolation", "log_bin_trust_function_creators"];
        $result = @mysqli_query($con, "SHOW VARIABLES WHERE Variable_name IN ('" . implode("','", $wantedVars) . "')");
        if (!$result) {
            // SHOW ... WHERE is unavailable on the oldest servers (MySQL 5.6
            // and earlier dialect); fall back to the unfiltered form.
            $result = @mysqli_query($con, "SHOW VARIABLES");
        }
        if ($result) {
            while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                $name = isset($row["Variable_name"]) ? $row["Variable_name"] : (isset($row["variable_name"]) ? $row["variable_name"] : null);
                if ($name !== null) {
                    $conf[(string)$name] = (string)(isset($row["Value"]) ? $row["Value"] : (isset($row["value"]) ? $row["value"] : ""));
                }
            }
            mysqli_free_result($result);
        }
        // Byte-sized variables; some (e.g. query_cache_size) were removed in
        // MySQL 8, so only report the ones this server actually provides.
        foreach (["max_allowed_packet", "key_buffer_size", "query_cache_size", "tmp_table_size", "max_heap_table_size", "innodb_buffer_pool_size", "innodb_log_file_size"] as $byteVar) {
            if (isset($conf[$byteVar])) {
                $directiveValues[$byteVar]["current"] = self::showBytes($conf[$byteVar]);
            } else {
                unset($directiveValues[$byteVar]);
            }
        }
        foreach (["innodb_lock_wait_timeout", "wait_timeout", "interactive_timeout", "sql_mode", "log_error", "max_connections", "thread_cache_size", "innodb_buffer_pool_instances", "innodb_io_capacity_max"] as $plainVar) {
            $directiveValues[$plainVar]["current"] = isset($conf[$plainVar]) ? $conf[$plainVar] : "Unknown";
        }
        $directiveValues["innodb_file_per_table"]["current"] = isset($conf["innodb_file_per_table"]) ? ucfirst(strtolower($conf["innodb_file_per_table"])) : "Unknown";
        $directiveValues["innodb_stats_on_metadata"]["current"] = isset($conf["innodb_stats_on_metadata"]) ? ucfirst(strtolower($conf["innodb_stats_on_metadata"])) : "Unknown";

        $username = (string)(isset($_SESSION["username"]) ? $_SESSION["username"] : "");
        $pattern = "%" . addcslashes($username, "%_\\") . "%";
        $log_bin_trust_function_creators_current = "Off";
        $log_bin_trust_function_creators_status = true;
        $stmt = @mysqli_prepare($con, "SELECT 1 FROM information_schema.user_privileges WHERE IS_GRANTABLE = 'YES' AND (PRIVILEGE_TYPE LIKE 'SUPER' OR PRIVILEGE_TYPE LIKE 'CREATE ROUTINE' OR PRIVILEGE_TYPE LIKE 'TRIGGER') AND GRANTEE LIKE ?");
        if ($stmt) {
            $stmt->bind_param("s", $pattern);
            if ($stmt->execute()) {
                $hasPrivilege = false;
                if (method_exists($stmt, "get_result")) {
                    $result2 = $stmt->get_result();
                    $hasPrivilege = ($result2 && $result2->num_rows > 0);
                    if ($result2) {
                        $result2->free();
                    }
                } else {
                    $boundOne = null;
                    $stmt->bind_result($boundOne);
                    $hasPrivilege = (bool)$stmt->fetch();
                }
                if ($hasPrivilege) {
                    $log_bin_trust_function_creators_current = "On";
                    $log_bin_trust_function_creators_status = false;
                }
            }
            $stmt->close();
        }
        if (isset($conf["log_bin_trust_function_creators"])) {
            $directiveValues["log_bin_trust_function_creators"]["current"] = ucfirst(strtolower($conf["log_bin_trust_function_creators"]));
            $status = ucfirst(strtolower($conf["log_bin_trust_function_creators"])) === "On" ? false : true;
            $directiveValues["log_bin_trust_function_creators"]["status"] = ($status === false ? false : $log_bin_trust_function_creators_status);
        } else {
            $directiveValues["log_bin_trust_function_creators"]["current"] = $log_bin_trust_function_creators_current;
            $directiveValues["log_bin_trust_function_creators"]["status"] = $log_bin_trust_function_creators_status;
        }
        if (isset($conf["tx_isolation"])) {
            $directiveValues["tx_isolation"] = ["current" => $conf["tx_isolation"], "recommended" => false];
        }
        if (isset($conf["transaction_isolation"])) {
            $directiveValues["transaction_isolation"] = ["current" => $conf["transaction_isolation"], "recommended" => false];
        }
        if (isset($conf["max_allowed_packet"]) && $conf["max_allowed_packet"] < 16777216) {
            $directiveValues["max_allowed_packet"]["status"] = true;
        }
        if (isset($conf["innodb_lock_wait_timeout"]) && $conf["innodb_lock_wait_timeout"] < 600) {
            $directiveValues["innodb_lock_wait_timeout"]["status"] = true;
        }
        if (isset($conf["wait_timeout"]) && $conf["wait_timeout"] < 600) {
            $directiveValues["wait_timeout"]["status"] = true;
        }
        if (isset($conf["interactive_timeout"]) && $conf["interactive_timeout"] < 600) {
            $directiveValues["interactive_timeout"]["status"] = true;
        }
        if (!empty($conf["sql_mode"]) && (strpos($conf["sql_mode"], "STRICT_TRANS_TABLE") !== false || strpos($conf["sql_mode"], "ONLY_FULL_GROUP_BY") !== false)) {
            $directiveValues["sql_mode"]["status"] = true;
        }
        if ($onlyError) {
            foreach ($directiveValues as $key => $value) {
                if (empty($value["status"])) {
                    unset($directiveValues[$key]);
                }
            }
        }
        return $directiveValues;
    }

    /*
    Get system details.
    @return array
    */

    public static function getSystemInfo() {
        $root_directory = getcwd();
        if ($root_directory === false || $root_directory === "") {
            $root_directory = __DIR__;
        }
        $ini = static::getPhpIniConf();
        $params = ["Local directory" => $root_directory];

        // When the checker sits in a vtiger root, also show the CRM version.
        $vtigerVersionFile = null;
        foreach ([__DIR__ . "/vtigerversion.php", "vtigerversion.php"] as $candidate) {
            if (file_exists($candidate)) {
                $vtigerVersionFile = $candidate;
                break;
            }
        }
        if ($vtigerVersionFile !== null) {
            $vtiger_current_version = null;
            $patch_version = null;
            include $vtigerVersionFile;
            if (!empty($vtiger_current_version)) {
                $params["Vtiger version"] = $vtiger_current_version;
            }
            if (!empty($patch_version)) {
                $params["Patch version"] = $patch_version;
            }
        }

        if (self::$displayCapacity) {
            $total = false;
            $free = false;
            if (function_exists("disk_total_space") && function_exists("disk_free_space") && is_dir($root_directory)) {
                $total = @disk_total_space($root_directory);
                $free = @disk_free_space($root_directory);
            }
            if ($total !== false && $free !== false) {
                $params["Capacity"] = "Total: " . self::showBytes($total) . ", Used: " . self::showBytes($total - $free) . ", Free: " . self::showBytes($free);
            } else {
                $params["Capacity"] = "Unknown";
            }
        }
        $params["Operating system"] = function_exists("php_uname") ? php_uname() : "Unknown";
        if (isset($ini["SAPI"])) {
            $params["Server API"] = $ini["SAPI"];
        }
        if (isset($ini["LOG_FILE"])) {
            $params["Logs"] = $ini["LOG_FILE"];
        }
        if (isset($ini["INI_FILE"])) {
            $params["PHP configuration"] = $ini["INI_FILE"];
        }
        return $params;
    }

    /*
    Get php.ini configuration.
    @return array
    */

    public static function getPhpIniConf() {
        $iniAll = @ini_get_all();
        if (!is_array($iniAll)) {
            $iniAll = [];
        }
        $values = [];
        foreach (static::getStabilitIniConf() as $key => $value) {
            if (isset($iniAll[$key])) {
                $values[$key] = $iniAll[$key]["local_value"];
            }
        }
        $values["PHP"] = PHP_VERSION;
        $values["SAPI"] = PHP_SAPI;
        $values["INI_FILE"] = !function_exists("php_ini_loaded_file") || self::exec_disabled("php_ini_loaded_file") ? "Unable to show for security reasons" : @php_ini_loaded_file();
        $values["INI_FILES"] = !function_exists("php_ini_scanned_files") || self::exec_disabled("php_ini_scanned_files") ? "Unable to show for security reasons" : @php_ini_scanned_files();
        $values["LOG_FILE"] = isset($iniAll["error_log"]["local_value"]) ? $iniAll["error_log"]["local_value"] : "";
        return $values;
    }

    /*
    Validate number greater than recommended.
    @param mixed $row
    @return mixed
    */

    public static function validateGreater($row, $isCli) {
        $current = trim((string)(isset($row["current"]) ? $row["current"] : ""));
        if ($current === "") {
            $row["incorrect"] = true;
        } elseif (is_numeric($current)) {
            $value = (float)$current;
            // 0 and -1 mean "unlimited" for time-related directives.
            if ($value > 0 && $value < (float)$row["recommended"]) {
                $row["incorrect"] = true;
            }
        } else {
            $row["incorrect"] = true;
        }
        return $row;
    }

    /*
    Validate number in bytes greater than recommended.
    @param mixed $row
    @return mixed
    */

    public static function validateGreaterMb($row, $isCli) {
        $current = trim((string)(isset($row["current"]) ? $row["current"] : ""));
        if ($current === "-1") {
            // -1 means "unlimited" (e.g. memory_limit).
            $row["current"] = "Unlimited";
        } else {
            if (self::parseBytes($current) < self::parseBytes($row["recommended"])) {
                $row["incorrect"] = true;
            }
            $row["current"] = self::showBytes($current);
        }
        $row["recommended"] = self::showBytes(self::parseBytes($row["recommended"]));
        return $row;
    }

    /*
    Validate on and off values.
    @param mixed $row
    @return mixed
    */

    public static function validateOnOff($row, $isCli) {
        $current = self::iniBoolValue(isset($row["current"]) ? $row["current"] : null);
        if ($current !== self::iniBoolValue(isset($row["recommended"]) ? $row["recommended"] : "Off")) {
            $row["incorrect"] = true;
        }
        $row["current"] = $current ? "On" : "Off";
        return $row;
    }

    /*
    Validate on, off and int values.
    @param mixed $row
    @return mixed
    */

    public static function validateOnOffInt($row, $isCli) {
        $current = trim((string)(isset($row["current"]) ? $row["current"] : ""));
        if (!$isCli && strtolower($current) !== "on") {
            if (!is_numeric($current) || (int)$current < 4096) {
                $row["incorrect"] = true;
            }
        }
        return $row;
    }

    /*
    Validate equal value "recommended == current".
    @param mixed $row
    @return mixed
    */

    public static function validateEqual($row, $isCli) {
        if ((int)(isset($row["current"]) ? $row["current"] : 0) !== (int)$row["recommended"]) {
            $row["incorrect"] = true;
        }
        return $row;
    }

    /*
    Validate php version. The displayed "recommended" series is dynamic
    (see getStabilitIniConf); correctness is judged against the
    ParsVT-supported range [phpMin, max] (5.6.0 – 8.3.38).
    @param mixed $row
    @return mixed
    */

    public static function validatePhp($row, $isCli) {
        $current = (string)(isset($row["current"]) ? $row["current"] : PHP_VERSION);
        $max = (string)(isset($row["max"]) ? $row["max"] : self::$phpMax);
        if (version_compare($current, self::$phpMin, "<") || version_compare($current, $max, ">")) {
            $row["incorrect"] = true;
        }
        return $row;
    }

    public static function GetIonCubeLoaderVersion() {
        if (function_exists("ioncube_loader_iversion")) {
            $version = (int)ioncube_loader_iversion();
            return sprintf("%d.%d.%d", (int)($version / 10000), (int)(($version / 100) % 100), $version % 100);
        }
        return "Not found!";
    }

    public static function validateIonCubeInstalledVersion($row, $isCli) {
        // Mirrors the Configuration model: the relevant value is which PHP
        // range the installed encoder/loader generation is compatible with.
        if (version_compare(PHP_VERSION, "7.4.0") >= 0) {
            $iconcube_version = "7.4";
            $iconcube_recommended = "Compatible with PHP 7.4.0 and higher";
        } elseif (version_compare(PHP_VERSION, "5.6.0") >= 0) {
            $iconcube_version = "5.6";
            $iconcube_recommended = "Compatible with PHP 5.6.0 to 7.4.33";
        } else {
            $iconcube_version = "5.4";
            $iconcube_recommended = "Compatible with PHP 5.4.0 to 5.4.45";
        }
        $row["current"] = "PHP " . $iconcube_version;
        $row["recommended"] = $iconcube_recommended;
        return $row;
    }

    public static function validateIonCube($row, $isCli) {
        $version = self::GetIonCubeLoaderVersion();
        $row["current"] = $version;
        $row["recommended"] = self::$latest_ioncube;
        // The newest loader generation available depends on the PHP version
        // (10.x is the last for PHP 5.6/7.1, 14.x+ covers 7.2 and later), so
        // the minimum acceptable version follows the running PHP instead of
        // flagging every legacy server as incorrect.
        if (version_compare(PHP_VERSION, "7.2.0") >= 0) {
            $minimumVersion = "14.0.0";
        } elseif (version_compare(PHP_VERSION, "5.6.0") >= 0) {
            $minimumVersion = "10.0.0";
        } else {
            $minimumVersion = "8.0.0";
        }
        if (!function_exists("ioncube_loader_iversion") || version_compare($version, $minimumVersion, "<")) {
            $row["incorrect"] = true;
        }
        return $row;
    }

    /*
    Validate date timezone.
    @param mixed $row
    @return mixed
    */

    public static function validateTimezone($row, $isCli) {
        // vtiger's $default_timezone (loaded from config.inc.php by the entry
        // script) is authoritative when present, mirroring
        // ParsVT_Configuration_Model::validateTimezone(). Note ini_get()
        // reports "UTC" when php.ini sets nothing, so the ini value is only
        // a fallback for the standalone (non-vtiger) deployment.
        $timezone = trim((string)(((isset($GLOBALS["default_timezone"]) ? $GLOBALS["default_timezone"] : "") ?: (ini_get("date.timezone") ?: ""))));
        if ($timezone === "") {
            $row["current"] = "(not set)";
            $row["incorrect"] = true;
            return $row;
        }
        $row["current"] = $timezone;
        try {
            new DateTimeZone($timezone);
        } catch (Exception $e) {
            $row["current"] = "Invalid TimeZone " . $timezone;
            $row["incorrect"] = true;
        }
        return $row;
    }

    /*
    Convert error number to string.
    @param int $value
    @return string[]
    */

    public static function error2string($value) {
        $levels = [];
        $value = (int)$value;
        if (($value & E_ALL) == E_ALL) {
            $levels[] = "E_ALL";
            $value &= ~E_ALL;
        }
        // Built here (instead of a static property) so a future PHP that
        // drops the E_STRICT constant (merged into E_ALL since PHP 8.4)
        // cannot break class loading.
        $levelNames = [
            E_ERROR => "E_ERROR",
            E_WARNING => "E_WARNING",
            E_PARSE => "E_PARSE",
            E_NOTICE => "E_NOTICE",
            E_CORE_ERROR => "E_CORE_ERROR",
            E_CORE_WARNING => "E_CORE_WARNING",
            E_COMPILE_ERROR => "E_COMPILE_ERROR",
            E_COMPILE_WARNING => "E_COMPILE_WARNING",
            E_USER_ERROR => "E_USER_ERROR",
            E_USER_WARNING => "E_USER_WARNING",
            E_USER_NOTICE => "E_USER_NOTICE",
            E_RECOVERABLE_ERROR => "E_RECOVERABLE_ERROR",
            E_DEPRECATED => "E_DEPRECATED",
            E_USER_DEPRECATED => "E_USER_DEPRECATED",
        ];
        if (defined("E_STRICT")) {
            $levelNames[E_STRICT] = "E_STRICT";
        }
        foreach ($levelNames as $level => $name) {
            if (($value & $level) == $level) {
                $levels[] = $name;
            }
        }
        return $levels;
    }

    /*
    Validate error reporting.
    @param mixed $row
    @return mixed
    */

    public static function validateErrorReporting($row, $isCli) {
        // error_reporting() is always an int; use the value captured by the
        // entry script before it zeroes reporting to keep the page clean.
        $original = isset($GLOBALS["PARSVT_CHECKER_ORIGINAL_ERROR_REPORTING"]) ? $GLOBALS["PARSVT_CHECKER_ORIGINAL_ERROR_REPORTING"] : error_reporting();
        $errorReporting = self::error2string((int)$original);
        if (in_array("E_DEPRECATED", $errorReporting, true) || in_array("E_STRICT", $errorReporting, true) || in_array("E_WARNING", $errorReporting, true) || in_array("E_NOTICE", $errorReporting, true) || in_array("E_ALL", $errorReporting, true)) {
            $row["incorrect"] = true;
        }
        $row["current"] = $errorReporting ? implode(" & ", $errorReporting) : "0";
        return $row;
    }

    /*
    Validate disabled functions.
    @param mixed $row
    @return mixed
    */

    public static function validateDisableFunctions($row, $isCli) {
        $functions = [
            "exec",
            "shell_exec",
            "system",
            "ini_set",
            "passthru",
            "popen",
            "curl_exec",
            "readfile",
            "eval",
            "ftp_connect",
            "php_uname",
        ];
        $raw = (string)(@ini_get("disable_functions") ?: "");
        $disabled = [];
        foreach (explode(",", $raw) as $item) {
            $item = trim($item);
            if ($item !== "") {
                $disabled[] = $item;
            }
        }
        $row["current"] = implode(" , ", $disabled);
        foreach ($disabled as $item) {
            if (in_array(strtolower($item), $functions, true)) {
                $row["incorrect"] = true;
            }
        }
        return $row;
    }

    /*
    Get ini flag.
    @param mixed $val
    @return string
    */

    private static function getFlag($val) {
        return self::iniBoolValue($val) ? "On" : "Off";
    }

    public static function getRemoteIP($onlyIP = false) {
        $address = (string)(isset($_SERVER["REMOTE_ADDR"]) ? $_SERVER["REMOTE_ADDR"] : "");
        $remote_ip = [];
        //Append the NGINX X-Real-IP header, if set
        if (!empty($_SERVER["HTTP_X_REAL_IP"])) {
            $remote_ip[] = "X-Real-IP: " . $_SERVER["HTTP_X_REAL_IP"];
        }
        //Append the X-Forwarded-For header, if set
        if (!empty($_SERVER["HTTP_X_FORWARDED_FOR"])) {
            $remote_ip[] = "X-Forwarded-For: " . $_SERVER["HTTP_X_FORWARDED_FOR"];
        }
        if (!empty($remote_ip) && $onlyIP == false) {
            $address .= "(" . implode(",", $remote_ip) . ")";
        }
        return $address;
    }

    public static function parseBytes($str) {
        $str = trim((string)$str);
        if (is_numeric($str)) {
            return floatval($str);
        }
        $bytes = 0.0;
        if (preg_match("/([0-9\.]+)\s*([a-z]*)/i", $str, $regs)) {
            $bytes = floatval($regs[1]);
            switch (strtolower($regs[2])) {
                case "g":
                case "gb":
                    $bytes *= 1073741824;
                    break;
                case "m":
                case "mb":
                    $bytes *= 1048576;
                    break;
                case "k":
                case "kb":
                    $bytes *= 1024;
                    break;
            }
        }
        return floatval($bytes);
    }

    public static function showBytes($bytes, &$unit = null) {
        $bytes = self::parseBytes($bytes);
        if ($bytes < 0) {
            $unit = "B";
            return sprintf("%d ", (int)$bytes) . $unit;
        }
        if ($bytes >= 1073741824) {
            $unit = "GB";
            $gb = $bytes / 1073741824;
            $str = sprintf($gb >= 10 ? "%d " : "%.1f ", $gb) . $unit;
        } elseif ($bytes >= 1048576) {
            $unit = "MB";
            $mb = $bytes / 1048576;
            $str = sprintf($mb >= 10 ? "%d " : "%.1f ", $mb) . $unit;
        } elseif ($bytes >= 1024) {
            $unit = "KB";
            $str = sprintf("%d ", round($bytes / 1024)) . $unit;
        } else {
            $unit = "B";
            $str = sprintf("%d ", (int)$bytes) . $unit;
        }
        return $str;
    }

    public static function getMaxUploadSize() {
        //Find max filesize value
        $maxFileSize = self::parseBytes((string)(ini_get("upload_max_filesize") ?: ""));
        $maxPostSize = self::parseBytes((string)(ini_get("post_max_size") ?: ""));
        if ($maxPostSize > 0 && $maxPostSize < $maxFileSize) {
            $maxFileSize = $maxPostSize;
        }
        return $maxFileSize;
    }

    public static function exec_disabled($value = "exec") {
        $raw = (string)(ini_get("disable_functions") ?: "");
        $disabled = [];
        foreach (explode(",", $raw) as $item) {
            $item = strtolower(trim($item));
            if ($item !== "") {
                $disabled[] = $item;
            }
        }
        return in_array(strtolower((string)$value), $disabled, true);
    }
}

?>
