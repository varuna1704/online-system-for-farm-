<?php
require __DIR__ . '/../includes/con_pg.php';

$tableOrder = array(
    'users',
    'admin',
    'products',
    'cart',
    'home',
    'crop',
    'vegetable',
    'fruit',
    'demo',
    'student',
    'student1',
    'student2',
    'students',
    'stud2',
    'users1',
    'varuna',
    'product',
    'product1',
    'productdemo',
    'cvfimg',
    'cvfimg1',
);

$tableResult = pg_query(
    $con,
    "SELECT table_name
     FROM information_schema.tables
     WHERE table_schema = 'public' AND table_type = 'BASE TABLE'
     ORDER BY table_name"
);

$availableTables = array();
while ($row = pg_fetch_assoc($tableResult)) {
    $availableTables[] = $row['table_name'];
}

$orderedTables = array_values(array_unique(array_merge($tableOrder, $availableTables)));
$tables = array();
$totalRows = 0;

foreach ($orderedTables as $tableName) {
    if (!in_array($tableName, $availableTables, true)) {
        continue;
    }

    $columnQuery = pg_query_params(
        $con,
        "SELECT column_name, data_type
         FROM information_schema.columns
         WHERE table_schema = 'public' AND table_name = $1
         ORDER BY ordinal_position",
        array($tableName)
    );

    $columns = array();
    $selectParts = array();
    while ($column = pg_fetch_assoc($columnQuery)) {
        $columns[] = $column;
        $columnIdent = pg_escape_identifier($con, $column['column_name']);

        if ($column['data_type'] === 'bytea') {
            $selectParts[] = sprintf(
                "CASE WHEN %s IS NULL THEN NULL ELSE '[binary ' || octet_length(%s) || ' bytes]' END AS %s",
                $columnIdent,
                $columnIdent,
                $columnIdent
            );
        } else {
            $selectParts[] = $columnIdent;
        }
    }

    $tableIdent = pg_escape_identifier($con, $tableName);
    $countQuery = pg_query($con, "SELECT COUNT(*) AS row_count FROM {$tableIdent}");
    $rowCount = (int) pg_fetch_result($countQuery, 0, 'row_count');
    $totalRows += $rowCount;

    $rows = array();
    if (!empty($selectParts)) {
        $dataQuery = pg_query(
            $con,
            "SELECT " . implode(', ', $selectParts) . " FROM {$tableIdent} ORDER BY 1"
        );

        while ($row = pg_fetch_assoc($dataQuery)) {
            $rows[] = $row;
        }
    }

    $tables[] = array(
        'name' => $tableName,
        'row_count' => $rowCount,
        'columns' => $columns,
        'rows' => $rows,
    );
}

$sampledTables = array('demo', 'student', 'student1', 'users1');

function format_cell_value($value)
{
    if ($value === null || $value === '') {
        return '<span class="muted">-</span>';
    }

    $value = (string) $value;
    if (strlen($value) > 90) {
        $value = substr($value, 0, 87) . '...';
    }

    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database View</title>
    <style>
        :root {
            --ink: #0f172a;
            --muted: #475569;
            --sky: #0ea5e9;
            --blue: #1d4ed8;
            --sun: #f59e0b;
            --panel: rgba(255, 255, 255, 0.82);
            --line: rgba(148, 163, 184, 0.35);
            --shadow: 0 24px 60px rgba(15, 23, 42, 0.16);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Trebuchet MS", "Segoe UI", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(14, 165, 233, 0.28), transparent 26%),
                radial-gradient(circle at top right, rgba(245, 158, 11, 0.24), transparent 24%),
                linear-gradient(160deg, #dbeafe 0%, #e2e8f0 55%, #f8fafc 100%);
            min-height: 100vh;
        }

        .page {
            width: min(1220px, 94%);
            margin: 0 auto;
            padding: 1.25rem 0 3rem;
        }

        .topbar {
            display: flex;
            gap: 0.75rem;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-bottom: 1rem;
        }

        .brand {
            font-size: 1.55rem;
            font-weight: 800;
            letter-spacing: 0.4px;
        }

        .topbar a {
            text-decoration: none;
            color: #e2e8f0;
            background: #0f172a;
            padding: 0.65rem 1rem;
            border-radius: 999px;
            font-weight: 700;
            transition: transform 0.18s ease, background 0.18s ease;
        }

        .topbar a:hover {
            transform: translateY(-2px);
            background: #1e293b;
        }

        .hero {
            background: var(--panel);
            border: 1px solid rgba(255, 255, 255, 0.62);
            border-radius: 28px;
            box-shadow: var(--shadow);
            padding: 1.4rem;
            margin-bottom: 1rem;
        }

        .hero h1 {
            margin: 0 0 0.5rem;
            font-size: clamp(1.8rem, 4vw, 2.7rem);
            color: var(--blue);
        }

        .hero p {
            margin: 0.2rem 0;
            line-height: 1.65;
            color: var(--muted);
        }

        .badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem;
            margin-top: 1rem;
        }

        .badge {
            background: rgba(14, 165, 233, 0.12);
            border: 1px solid rgba(14, 165, 233, 0.2);
            color: var(--blue);
            padding: 0.55rem 0.9rem;
            border-radius: 999px;
            font-weight: 700;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(185px, 1fr));
            gap: 0.9rem;
            margin: 1rem 0 1.35rem;
        }

        .summary-card {
            display: block;
            text-decoration: none;
            color: inherit;
            background: rgba(255, 255, 255, 0.75);
            border: 1px solid rgba(255, 255, 255, 0.6);
            border-radius: 20px;
            padding: 1rem;
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.08);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 30px rgba(15, 23, 42, 0.14);
        }

        .summary-card h2 {
            margin: 0;
            font-size: 1rem;
            word-break: break-word;
        }

        .summary-card .count {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--blue);
            margin-top: 0.55rem;
        }

        .summary-card .meta {
            margin-top: 0.25rem;
            color: var(--muted);
            font-size: 0.92rem;
        }

        .table-card {
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.65);
            border-radius: 24px;
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.1);
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .table-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.8rem;
            flex-wrap: wrap;
            margin-bottom: 0.9rem;
        }

        .table-card h3 {
            margin: 0;
            font-size: 1.35rem;
        }

        .table-card .pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: rgba(245, 158, 11, 0.13);
            color: #92400e;
            border-radius: 999px;
            padding: 0.45rem 0.8rem;
            font-weight: 700;
        }

        .columns {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            margin-bottom: 0.85rem;
        }

        .column-tag {
            font-family: Consolas, "Courier New", monospace;
            font-size: 0.83rem;
            background: rgba(15, 23, 42, 0.06);
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 0.35rem 0.65rem;
        }

        .table-wrap {
            overflow: auto;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: rgba(248, 250, 252, 0.92);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        th,
        td {
            padding: 0.78rem 0.85rem;
            border-bottom: 1px solid var(--line);
            text-align: left;
            vertical-align: top;
        }

        th {
            position: sticky;
            top: 0;
            background: #e0f2fe;
            color: #0c4a6e;
            font-size: 0.9rem;
            letter-spacing: 0.25px;
        }

        tr:nth-child(even) td {
            background: rgba(226, 232, 240, 0.32);
        }

        .muted {
            color: #64748b;
        }

        .note {
            margin-top: 0.8rem;
            color: var(--muted);
            font-size: 0.92rem;
        }

        @media (max-width: 760px) {
            .topbar {
                align-items: flex-start;
            }

            .topbar nav {
                display: flex;
                flex-wrap: wrap;
                gap: 0.55rem;
            }

            .table-card {
                padding: 0.9rem;
            }

            table {
                min-width: 620px;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="topbar">
            <div class="brand">Online Farm Database View</div>
            <nav>
                <a href="homepage.php">Home</a>
                <a href="farmer_dashboard.php">Dashboard</a>
                <a href="fertilizer_hub.php">Fertilizer Hub</a>
            </nav>
        </div>

        <section class="hero">
            <h1>Live Database Data</h1>
            <p>This page reads directly from the connected <strong>online_farm</strong> PostgreSQL database and shows every table in a cleaner browser view.</p>
            <p>Previously empty tables were seeded with sample rows for <strong><?php echo htmlspecialchars(implode(', ', $sampledTables), ENT_QUOTES, 'UTF-8'); ?></strong> so you can see useful output in each section.</p>
            <div class="badges">
                <span class="badge"><?php echo count($tables); ?> tables</span>
                <span class="badge"><?php echo $totalRows; ?> total rows</span>
                <span class="badge">Database: online_farm</span>
            </div>
        </section>

        <section class="summary-grid">
            <?php foreach ($tables as $table): ?>
                <a class="summary-card" href="#table-<?php echo htmlspecialchars($table['name'], ENT_QUOTES, 'UTF-8'); ?>">
                    <h2><?php echo htmlspecialchars($table['name'], ENT_QUOTES, 'UTF-8'); ?></h2>
                    <div class="count"><?php echo $table['row_count']; ?></div>
                    <div class="meta"><?php echo count($table['columns']); ?> columns</div>
                </a>
            <?php endforeach; ?>
        </section>

        <?php foreach ($tables as $table): ?>
            <section class="table-card" id="table-<?php echo htmlspecialchars($table['name'], ENT_QUOTES, 'UTF-8'); ?>">
                <div class="table-card-header">
                    <h3><?php echo htmlspecialchars($table['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <span class="pill"><?php echo $table['row_count']; ?> rows</span>
                </div>

                <div class="columns">
                    <?php foreach ($table['columns'] as $column): ?>
                        <span class="column-tag">
                            <?php echo htmlspecialchars($column['column_name'], ENT_QUOTES, 'UTF-8'); ?>
                            :
                            <?php echo htmlspecialchars($column['data_type'], ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    <?php endforeach; ?>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <?php foreach ($table['columns'] as $column): ?>
                                    <th><?php echo htmlspecialchars($column['column_name'], ENT_QUOTES, 'UTF-8'); ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($table['rows'])): ?>
                                <tr>
                                    <td colspan="<?php echo max(1, count($table['columns'])); ?>">
                                        <span class="muted">No rows found in this table.</span>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($table['rows'] as $row): ?>
                                    <tr>
                                        <?php foreach ($table['columns'] as $column): ?>
                                            <td><?php echo format_cell_value($row[$column['column_name']] ?? null); ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="note">Tip: binary image fields are shown as byte-size placeholders so the page stays readable.</div>
            </section>
        <?php endforeach; ?>
    </div>
</body>
</html>
