<?php
require_once('member.php');

/**
 * Members DAO.
 *
 * @author Zoey76
 */
class Members {

    private $inner_circle = [];

    private $team = [];

    private $core = [];

    private $datapack = [];

    private $initiate = [];

    private $adv_users = [];

    private $veterans = [];

    function __construct() {
        // Inner Circle
        $this->inner_circle[] = new Member('Aikimaniac', 'Former Datapack Team Leader');
        $this->inner_circle[] = new Member('DrHouse', 'Former Core Team Leader');
        $this->inner_circle[] = new Member('DrLecter', 'Former Datapack Team Leader');
        $this->inner_circle[] = new Member('nBd', 'Former Core Team Leader');
        $this->inner_circle[] = new Member('Zoey76', 'Project Leader');
        // Team
        $this->team[] = new Member('Zoey76', 'Project Leader');
        $this->team[] = new Member('HorridoJoho', 'Sr. Core Developer');
        $this->team[] = new Member('IvanTotov', 'Sr. Datapack Developer');
        $this->team[] = new Member('maneco2', 'Initiate');
        $this->team[] = new Member('Yeiij', 'Initiate');
        $this->team[] = new Member('Stalitsa', 'Initiate');
        $this->team[] = new Member('Kita', 'Initiate');
        // Core
        $this->core[] = new Member('Zoey76', 'Project Leader');
        $this->core[] = new Member('HorridoJoho', 'Sr. Core Developer');
        // Datapack
        $this->datapack[] = new Member('IvanTotov', 'Sr. Datapack Developer');
        // Initiate
        $this->initiate[] = new Member('maneco2', 'Initiate');
        $this->initiate[] = new Member('Yeiij', 'Initiate');
        $this->initiate[] = new Member('Stalitsa', 'Initiate');
        $this->initiate[] = new Member('Kita', 'Initiate');
        // Advanced User
        $this->adv_users[] = new Member('Pandragon', 'Advanced User');
        $this->adv_users[] = new Member('joxit', 'Advanced User');
        $this->adv_users[] = new Member('thorl2', 'Advanced User');
        $this->adv_users[] = new Member('JMD', 'Advanced User');
        $this->adv_users[] = new Member('netvirus', 'Advanced User');
        $this->adv_users[] = new Member('d!g0', 'Advanced User');
        $this->adv_users[] = new Member('Tryskell', 'Advanced User');
        $this->adv_users[] = new Member('LasTravel', 'Advanced User');
        $this->adv_users[] = new Member('Tavo22', 'Advanced User');
        $this->adv_users[] = new Member('u3games', 'Advanced User');
        $this->adv_users[] = new Member('valanths1990', 'Advanced User');
        $this->adv_users[] = new Member('FinalDestination', 'Advanced User');
        $this->adv_users[] = new Member('Avanael92', 'Advanced User');
        $this->adv_users[] = new Member('Sacrifice', 'Advanced User');
        $this->adv_users[] = new Member('ShinichiYao', 'Advanced User');
        $this->adv_users[] = new Member('gustavo87', 'Advanced User');
        // Former Inner Circle
        $this->veterans[] = new Member('L2Chef', 'Founder');
        $this->veterans[] = new Member('kadar', 'Former Inner Circle');
        $this->veterans[] = new Member('godson', 'Former Inner Circle');
        $this->veterans[] = new Member('yellowperil', 'Former Inner Circle');
        $this->veterans[] = new Member('Julian', 'Former Inner Circle');
        $this->veterans[] = new Member('Dalrond', 'Former Inner Circle');
        $this->veterans[] = new Member('ThePhoenixBird', 'Former Inner Circle & Forum Administrator');
        $this->veterans[] = new Member('warrax', 'Core Team Leader');
        // Former Sr. Core Developer
        $this->veterans[] = new Member('warrax', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('Drakin-Korin', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('sh1ny', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('Unleashed', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('Drax', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('MtRiX', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('Advi', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('mastermind007', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('Wooden', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('KenM', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('Sami', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('gigiikun', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('Ahmed', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('JIV', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('GodKratos', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('_DS_', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('janiii', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('BiggBoss', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('Yesod', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('UnAfraid', 'Former Sr. Core Developer');
        $this->veterans[] = new Member('Zealar', 'Former Sr. Core Developer');
        // Former Jr. Core Developer
        $this->veterans[] = new Member('poltomb', 'Former Jr. Core Developer');
        $this->veterans[] = new Member('Charus', 'Former Jr. Core Developer');
        $this->veterans[] = new Member('mrTJO', 'Former Jr. Core Developer');
        $this->veterans[] = new Member('Forsaiken', 'Former Jr. Core Developer');
        $this->veterans[] = new Member('ZaKaX', 'Former Jr. Core Developer');
        $this->veterans[] = new Member('Nik', 'Former Jr. Core Developer');
        $this->veterans[] = new Member('NosBit', 'Former Jr. Core Developer');
        $this->veterans[] = new Member('Sdw', 'Former Jr. Core Developer');
        // Former Sr. Datapack Developer
        $this->veterans[] = new Member('Adry85', 'Former Datapack Team Leader');
        $this->veterans[] = new Member('Rolarga', 'Former Sr. Datapack Developer');
        $this->veterans[] = new Member('NewAge', 'Former Sr. Datapack Developer');
        $this->veterans[] = new Member('disKret', 'Former Sr. Datapack Developer');
        $this->veterans[] = new Member('slyce', 'Former Sr. Datapack Developer');
        $this->veterans[] = new Member('Fulminus', 'Former Sr. Datapack Developer');
        $this->veterans[] = new Member('Hexa', 'Former Sr. Datapack Developer');
        $this->veterans[] = new Member('MELERIX', 'Former Sr. Datapack Developer');
        $this->veterans[] = new Member('lion', 'Former Sr. Datapack Developer');
        $this->veterans[] = new Member('Sandro', 'Former Sr. Datapack Developer');
        $this->veterans[] = new Member('kerberos_20', 'Former Sr. Datapack Developer');
        $this->veterans[] = new Member('Bloodshed', 'Former Sr. Datapack Developer');
        $this->veterans[] = new Member('Gnacik', 'Former Sr. Datapack Developer');
        // Former Jr. Datapack Developer
        $this->veterans[] = new Member('Enforcer', 'Former Jr. Core Developer');
        $this->veterans[] = new Member('t0rm3nt0r', 'Former Jr. Core Developer');
        $this->veterans[] = new Member('Tan', 'Former Jr. Core Developer');
        $this->veterans[] = new Member('malyelfik', 'Former Jr. Core Developer');
        $this->veterans[] = new Member('nonom', 'Former Jr. Datapack Developer');
        // Former Initiate
        $this->veterans[] = new Member('denser', 'Former Initiate');
        $this->veterans[] = new Member('St3eT', 'Former Initiate');
        $this->veterans[] = new Member('VlLight', 'Former Initiate');
        $this->veterans[] = new Member('Battlecruiser', 'Former Initiate');
        $this->veterans[] = new Member('Zephyr', 'Former Initiate');
        // Former Contributors
        $this->veterans[] = new Member('DETH', 'Former Contributor');
        $this->veterans[] = new Member('Delicioso', 'Former Contributor');
        $this->veterans[] = new Member('OverlordQ', 'Former Contributor');
        $this->veterans[] = new Member('zerghase', 'Former Contributor');
    }

    public function getMembers(string $type) {
        $result = [];
        switch ($type) {
            case 'team':
                $result = $this->team;
                break;
            case 'inner_circle':
                $result = $this->inner_circle;
                break;
            case 'core':
                $result = $this->core;
                break;
            case 'datapack':
                $result = $this->datapack;
                break;
            case 'initiate':
                $result = $this->initiate;
                break;
            case 'adv_users':
                $result = $this->adv_users;
                break;
            case 'veterans':
                $result = $this->veterans;
                break;
        }
        return $result;
    }
}