<?php
// Must use an external API in real time
// Looks up the exchange rate to convert $from currency into $to currency,
function get_exchange_rate($from, $to)
{
    if ($from == $to)
        return 1.0;
    $url = "https://open.er-api.com/v6/latest/" . $from;
    $json = @file_get_contents($url);

    if ($json === false)
        return false;

    $data = json_decode($json, true);
    if (!isset($data['rates'][$to]))
        return false;

    return $data['rates'][$to];
}

// Actual math for splitting up tabs is done in the app using PHP/JS
// keyed by user_id with how much that person paid / owes / their balance
function calculate_balances($members, $purchases)
{
    $total_cost = 0;
    foreach ($purchases as $p)
        $total_cost += $p['home_cost'];

    // figure out each member's share using their contribution percentage
    // if set otherwise splitting evenly
    $has_contribution = false;
    foreach ($members as $m)
        if (isset($m['contribution']) && !empty($m['contribution']))
            $has_contribution = true;

    $balances = array();
    foreach ($members as $m)
    {
        $uid = $m['user_id'];
        $balances[$uid] = array(
            'name'  => $m['given_name'],
            'paid'  => 0,
            'owes'  => 0,
            'net'   => 0
        );

        if ($has_contribution)
            $balances[$uid]['owes'] = $total_cost * ($m['contribution'] / 100);
        else
            $balances[$uid]['owes'] = $total_cost / count($members);
    }

    foreach ($purchases as $p)
    {
        $uid = $p['user_id'];
        if (isset($balances[$uid]))
            $balances[$uid]['paid'] += $p['home_cost'];
    }

    foreach ($balances as $uid => $b)
        $balances[$uid]['net'] = $b['paid'] - $b['owes'];

    return $balances;
}

// settle-up transactions, by matching the biggest debtor against the
function simplify_debts($balances)
{
    $creditors = array();
    $debtors = array();

    foreach ($balances as $uid => $b)
    {
        if ($b['net'] > 0.01)
            $creditors[] = array('uid' => $uid, 'name' => $b['name'], 'amount' => $b['net']);
        else if ($b['net'] < -0.01)
            $debtors[] = array('uid' => $uid, 'name' => $b['name'], 'amount' => -$b['net']);
    }

    $transactions = array();
    $i = 0;
    $j = 0;

    while ($i < count($debtors) && $j < count($creditors))
    {
        $pay = min($debtors[$i]['amount'], $creditors[$j]['amount']);

        $transactions[] = array(
            'from'   => $debtors[$i]['name'],
            'to'     => $creditors[$j]['name'],
            'amount' => $pay
        );

        $debtors[$i]['amount'] -= $pay;
        $creditors[$j]['amount'] -= $pay;

        if ($debtors[$i]['amount'] < 0.01)
            $i++;
        if ($creditors[$j]['amount'] < 0.01)
            $j++;
    }

    return $transactions;
}

// "contribution" is an optional addition - users can set a unique contribution percentage for each group member. If used, all contribution percentages for a group must total 100%. If not used, costs will be split evenly by default.
function contribution_total_is_valid($total)
{
    return abs($total - 100) <= 0.01;
}

function set_flash($message)
{
    $_SESSION['flash'] = $message;
}

function get_flash()
{
    if (!isset($_SESSION['flash']))
        return "";

    $message = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $message;
}
?>
