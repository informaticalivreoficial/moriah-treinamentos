<?php

namespace App\Services;

use App\Repositories\ConfigRepository;

class ConfigService
{
    protected $configRepository;
    protected $idConfig = 1;

    public function __construct(ConfigRepository $configRepository)
    {
        $this->configRepository = $configRepository;
    }

    public function getConfig()
    {
        $config = $this->configRepository->getConfigById($this->idConfig);
        return $config;
    }

    public function getMetaImg()
    {
        return $this->configRepository->getConfigById($this->idConfig)->getmetaimg();
    }
}