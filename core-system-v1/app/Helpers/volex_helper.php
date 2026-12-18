<?php

function volexCluster(string $projectUrl): string
{
    $request = service('request');
    $cluster = $request->getPost('id_cluster') ?? $request->getGet('id_cluster');
    if (in_array($cluster, ['all', '14', '15'], true)) {
        return $cluster;
    }

    return 'all';
}

function volexPageUrl(string $page, string $cluster): string
{
    $source = $page === 'site/generalinformation/index' ? encrypt_url('3huKI9') : '3huKI9';

    return base_url($page . '/' . $source) . '?id_cluster=' . rawurlencode($cluster);
}

function volexAnalysisUrl(string $action, ?string $projectUrl): string
{
    $page = 'site/analysis/' . $action;
    return $projectUrl === '3huKI9'
        ? volexPageUrl($page, volexCluster($projectUrl))
        : base_url($page . '/' . $projectUrl);
}
