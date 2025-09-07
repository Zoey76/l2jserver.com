<?php

/**
 * Member DTO.
 *
 * @author Zoey76
 */
class Member {
    public $nickname;
    public $rank;

    public function __construct($nickname, $rank) {
        $this->nickname = $nickname;
        $this->rank = $rank;
    }
}