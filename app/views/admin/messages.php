<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h2 style="font-size: 20px; font-weight: 700;">Inbound Inquiries</h2>
        <span class="badge">
            <?php echo count($data['messages']); ?> total
        </span>
    </div>

    <div class="card-body">
        <?php if (empty($data['messages'])): ?>
            <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 20px; opacity: 0.3;"></i>
                <p>No messages yet.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Sender</th>
                            <th>Message</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['messages'] as $msg): ?>
                            <tr>
                                <td style="white-space: nowrap; font-size: 13px; color: var(--text-muted);">
                                    <?php echo date('M d, Y H:i', strtotime($msg->created_at)); ?>
                                </td>
                                <td>
                                    <div style="font-weight: 600;">
                                        <?php echo $msg->name; ?>
                                    </div>
                                    <div style="font-size: 12px; color: var(--text-muted);">
                                        <?php echo $msg->email; ?>
                                    </div>
                                </td>
                                <td style="max-width: 400px;">
                                    <div style="font-size: 14px; line-height: 1.5; color: #e4e4e7;">
                                        <?php echo nl2br($msg->message); ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo $msg->status; ?>">
                                        <?php echo ucfirst($msg->status); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .status-badge {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-new {
        background: rgba(37, 99, 235, 0.1);
        color: var(--primary-color);
        border: 1px solid rgba(37, 99, 235, 0.2);
    }

    .status-read {
        background: rgba(255, 255, 255, 0.05);
        color: var(--text-muted);
        border: 1px solid var(--border-color);
    }

    .status-replied {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .table td {
        padding: 20px 15px;
        vertical-align: top;
    }

    .badge {
        background: var(--primary-color);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
</style>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>