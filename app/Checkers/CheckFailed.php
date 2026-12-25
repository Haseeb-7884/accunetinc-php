<?php

namespace App\Checkers;

use RuntimeException;

/** A check that couldn't run. The message is written for the visitor. */
class CheckFailed extends RuntimeException {}
