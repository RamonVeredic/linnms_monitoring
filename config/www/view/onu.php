<?php

$onuDetailViewModelPath = project_path('view', 'shared', 'models', 'OltDetailViewModel.php');
if (is_file($onuDetailViewModelPath)) require_once $onuDetailViewModelPath;
require_once __DIR__ . '/partials/onu/view.php';
require_once __DIR__ . '/partials/onu-list/view.php';
require_once LINNMS_UI_ROOT . '/controllers/olt/view-onu.php';

$onuReadData = is_array($onuDetail ?? null)
    ? onu_view_read_data((int)current_user_id(), (int)$onuDetail['id'])
    : [];
$onuView = is_array($onuDetail ?? null)
    ? onu_detail_view_model($onuReadData, $onuDetail, is_array($onuLive ?? null) ? $onuLive : [], $onuSnmpDetail ?? null, [], $onuIsProblem ?? false, $onuProblemDescription ?? null)
    : ['ok' => false];
$onuViewCapabilities = is_array($onuReadData['capabilities'] ?? null) ? $onuReadData['capabilities'] : [];
$onuServiceVlanNames = is_array($onuReadData['vlan_names'] ?? null) ? $onuReadData['vlan_names'] : [];
$onuServiceTcontProfiles = is_array($onuReadData['tcont_profiles'] ?? null) ? $onuReadData['tcont_profiles'] : [];
$onuServiceTrafficProfiles = is_array($onuReadData['traffic_profiles'] ?? null) ? $onuReadData['traffic_profiles'] : [];
$onuServiceVlans = is_array($onuReadData['vlan_ids'] ?? null) ? $onuReadData['vlan_ids'] : [];
$onuReturnUrl = public_page_url('onus');
if (is_string($_GET['list_return'] ?? null)) {
    parse_str($_GET['list_return'], $listReturn);
    $listReturn = array_filter($listReturn, 'is_string');
    $listPosition = $listReturn['position'] ?? '';
    if (preg_match('/^onu-position-\d{1,8}-\d{1,8}-\d{1,8}-\d{1,4}$/D', $listPosition) !== 1) {
        $listPosition = '';
    } elseif (!empty($onuDetail['id'])) {
        $listPosition .= '-' . onu_list_row_reference((int)$onuDetail['id']);
    }
    $onuReturnUrl = onu_list_filter_url(
        onu_list_filters_from_request($listReturn),
        max(1, (int)($listReturn['p'] ?? 1)),
        $listPosition
    );
}
?>
<a class="button secondary onu-detail-back" href="<?= h($onuReturnUrl) ?>"><i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali</a>
<?php require __DIR__ . '/partials/onu/body.php'; ?>
