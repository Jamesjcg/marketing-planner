<?php
require_once __DIR__ . '/includes/db.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$db = getDB();

try {
    switch ($action) {
        // ── CAMPAIGNS ──────────────────────────────────────────
        case 'get_campaigns':
            $stmt = $db->query("SELECT * FROM campaigns ORDER BY created_at DESC");
            echo json_encode(['ok' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
            break;

        case 'save_campaign':
            $id = intval($_POST['id'] ?? 0);
            $data = [
                ':name'        => trim($_POST['name'] ?? ''),
                ':description' => trim($_POST['description'] ?? ''),
                ':type'        => $_POST['type'] ?? 'organic',
                ':status'      => $_POST['status'] ?? 'active',
                ':start_date'  => $_POST['start_date'] ?? '',
                ':end_date'    => $_POST['end_date'] ?? '',
                ':objective'   => trim($_POST['objective'] ?? ''),
                ':budget'      => floatval($_POST['budget'] ?? 0),
            ];
            if ($id) {
                $sql = "UPDATE campaigns SET name=:name, description=:description, type=:type, status=:status,
                        start_date=:start_date, end_date=:end_date, objective=:objective, budget=:budget WHERE id=:id";
                $data[':id'] = $id;
            } else {
                $sql = "INSERT INTO campaigns (name,description,type,status,start_date,end_date,objective,budget)
                        VALUES (:name,:description,:type,:status,:start_date,:end_date,:objective,:budget)";
            }
            $db->prepare($sql)->execute($data);
            $newId = $id ?: $db->lastInsertId();
            echo json_encode(['ok' => true, 'id' => $newId]);
            break;

        case 'delete_campaign':
            $id = intval($_POST['id']);
            $db->prepare("DELETE FROM campaigns WHERE id=?")->execute([$id]);
            echo json_encode(['ok' => true]);
            break;

        // ── PHASES ─────────────────────────────────────────────
        case 'get_phases':
            $cid = intval($_GET['campaign_id']);
            $stmt = $db->prepare("SELECT p.*, GROUP_CONCAT(t.id||'|'||t.task||'|'||t.done, ';;') as tasks
                FROM phases p LEFT JOIN phase_tasks t ON t.phase_id = p.id
                WHERE p.campaign_id=? GROUP BY p.id ORDER BY p.week_start");
            $stmt->execute([$cid]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as &$r) {
                $r['tasks_parsed'] = [];
                if ($r['tasks']) {
                    foreach (explode(';;', $r['tasks']) as $t) {
                        if (!$t) continue;
                        [$tid, $task, $done] = explode('|', $t, 3);
                        $r['tasks_parsed'][] = ['id' => $tid, 'task' => $task, 'done' => (bool)$done];
                    }
                }
            }
            echo json_encode(['ok' => true, 'data' => $rows]);
            break;

        case 'save_phase':
            $id = intval($_POST['id'] ?? 0);
            $tasks = json_decode($_POST['tasks'] ?? '[]', true);
            $data = [
                ':campaign_id'  => intval($_POST['campaign_id']),
                ':name'         => trim($_POST['name'] ?? ''),
                ':description'  => trim($_POST['description'] ?? ''),
                ':week_start'   => intval($_POST['week_start']),
                ':week_end'     => intval($_POST['week_end']),
                ':color'        => $_POST['color'] ?? '#4f46e5',
                ':status'       => $_POST['status'] ?? 'pending',
            ];
            if ($id) {
                $data[':id'] = $id;
                $db->prepare("UPDATE phases SET campaign_id=:campaign_id, name=:name, description=:description,
                    week_start=:week_start, week_end=:week_end, color=:color, status=:status WHERE id=:id")->execute($data);
                $db->prepare("DELETE FROM phase_tasks WHERE phase_id=?")->execute([$id]);
            } else {
                $db->prepare("INSERT INTO phases (campaign_id,name,description,week_start,week_end,color,status)
                    VALUES (:campaign_id,:name,:description,:week_start,:week_end,:color,:status)")->execute($data);
                $id = $db->lastInsertId();
            }
            foreach ($tasks as $t) {
                if (trim($t['task'] ?? '')) {
                    $db->prepare("INSERT INTO phase_tasks (phase_id,task,done) VALUES (?,?,?)")
                       ->execute([$id, $t['task'], $t['done'] ? 1 : 0]);
                }
            }
            echo json_encode(['ok' => true, 'id' => $id]);
            break;

        case 'toggle_task':
            $tid = intval($_POST['task_id']);
            $done = intval($_POST['done']);
            $db->prepare("UPDATE phase_tasks SET done=? WHERE id=?")->execute([$done, $tid]);
            echo json_encode(['ok' => true]);
            break;

        case 'delete_phase':
            $db->prepare("DELETE FROM phases WHERE id=?")->execute([intval($_POST['id'])]);
            echo json_encode(['ok' => true]);
            break;

        // ── SOCIAL NETWORKS ────────────────────────────────────
        case 'get_socials':
            $cid = intval($_GET['campaign_id']);
            $stmt = $db->prepare("SELECT * FROM social_networks WHERE campaign_id=?");
            $stmt->execute([$cid]);
            echo json_encode(['ok' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
            break;

        case 'save_social':
            $id = intval($_POST['id'] ?? 0);
            $data = [
                ':campaign_id'    => intval($_POST['campaign_id']),
                ':network'        => $_POST['network'] ?? '',
                ':handle'         => trim($_POST['handle'] ?? ''),
                ':goal'           => trim($_POST['goal'] ?? ''),
                ':post_frequency' => trim($_POST['post_frequency'] ?? ''),
                ':active'         => intval($_POST['active'] ?? 1),
            ];
            if ($id) {
                $data[':id'] = $id;
                $db->prepare("UPDATE social_networks SET campaign_id=:campaign_id, network=:network, handle=:handle,
                    goal=:goal, post_frequency=:post_frequency, active=:active WHERE id=:id")->execute($data);
            } else {
                $db->prepare("INSERT INTO social_networks (campaign_id,network,handle,goal,post_frequency,active)
                    VALUES (:campaign_id,:network,:handle,:goal,:post_frequency,:active)")->execute($data);
                $id = $db->lastInsertId();
            }
            echo json_encode(['ok' => true, 'id' => $id]);
            break;

        case 'delete_social':
            $db->prepare("DELETE FROM social_networks WHERE id=?")->execute([intval($_POST['id'])]);
            echo json_encode(['ok' => true]);
            break;

        // ── CONTENT POSTS ──────────────────────────────────────
        case 'get_posts':
            $cid = intval($_GET['campaign_id']);
            $stmt = $db->prepare("SELECT * FROM content_posts WHERE campaign_id=? ORDER BY scheduled_date, id");
            $stmt->execute([$cid]);
            echo json_encode(['ok' => true, 'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
            break;

        case 'save_post':
            $id = intval($_POST['id'] ?? 0);
            $data = [
                ':campaign_id'   => intval($_POST['campaign_id']),
                ':phase_id'      => $_POST['phase_id'] ? intval($_POST['phase_id']) : null,
                ':network'       => $_POST['network'] ?? '',
                ':content_type'  => $_POST['content_type'] ?? 'post',
                ':title'         => trim($_POST['title'] ?? ''),
                ':description'   => trim($_POST['description'] ?? ''),
                ':scheduled_date'=> $_POST['scheduled_date'] ?? null,
                ':status'        => $_POST['status'] ?? 'draft',
                ':notes'         => trim($_POST['notes'] ?? ''),
            ];
            if ($id) {
                $data[':id'] = $id;
                $db->prepare("UPDATE content_posts SET campaign_id=:campaign_id, phase_id=:phase_id, network=:network,
                    content_type=:content_type, title=:title, description=:description,
                    scheduled_date=:scheduled_date, status=:status, notes=:notes WHERE id=:id")->execute($data);
            } else {
                $db->prepare("INSERT INTO content_posts (campaign_id,phase_id,network,content_type,title,description,scheduled_date,status,notes)
                    VALUES (:campaign_id,:phase_id,:network,:content_type,:title,:description,:scheduled_date,:status,:notes)")->execute($data);
                $id = $db->lastInsertId();
            }
            echo json_encode(['ok' => true, 'id' => $id]);
            break;

        case 'update_post_status':
            $db->prepare("UPDATE content_posts SET status=? WHERE id=?")
               ->execute([$_POST['status'], intval($_POST['id'])]);
            echo json_encode(['ok' => true]);
            break;

        case 'delete_post':
            $db->prepare("DELETE FROM content_posts WHERE id=?")->execute([intval($_POST['id'])]);
            echo json_encode(['ok' => true]);
            break;

        default:
            echo json_encode(['ok' => false, 'error' => 'Unknown action']);
    }
} catch (Exception $e) {
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
