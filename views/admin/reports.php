<style>
    /* 1. TỔNG THỂ & NỀN */
    .safety-monitor-container {
        animation: fadeIn 0.6s ease;
        font-family: 'Be Vietnam Pro', sans-serif;
    }

    /* 2. HEADER BANNER (Đồng bộ với các trang Admin khác) */
    .safety-status-card {
        background: white;
        border-radius: 24px;
        padding: 25px 35px;
        margin-bottom: 30px;
        border-left: 6px solid <?= empty($reports) ? '#10b981' : '#f43f5e' ?>;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .status-info h3 { font-size: 20px; font-weight: 800; color: #1e293b; margin: 0; }
    .status-info p { color: #94a3b8; font-size: 13px; margin-top: 5px; }

    /* 3. BẢNG DỮ LIỆU KÍNH MỜ SÁNG */
    .reports-wrapper {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        border-radius: 30px;
        border: 1px solid #fff;
        box-shadow: 0 20px 50px rgba(0,0,0,0.02);
        overflow: hidden;
    }

    .safety-table { width: 100%; border-collapse: collapse; }
    .safety-table th {
        background: #f8fafc;
        padding: 20px 25px;
        text-align: left;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #64748b;
        font-weight: 800;
        border-bottom: 1px solid #f1f5f9;
    }

    .report-row {
        border-bottom: 1px solid #f8fafc;
        transition: 0.3s;
    }
    .report-row:hover { background: #f0fdfa; } /* Highlight màu teal nhạt khi hover */

    .report-row td { padding: 25px; vertical-align: top; }

    /* 4. CHI TIẾT NỘI DUNG */
    .author-tag {
        display: inline-block;
        padding: 4px 12px;
        background: #f1f5f9;
        color: #475569;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .violation-bubble {
        background: #fff;
        padding: 15px;
        border-radius: 20px;
        border: 1px solid #f1f5f9;
        font-size: 14px;
        color: #475569;
        line-height: 1.6;
        box-shadow: 0 4px 10px rgba(0,0,0,0.01);
    }

    .reason-alert {
        margin-top: 10px;
        color: #f43f5e;
        font-size: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* 5. NÚT HÀNH ĐỘNG DẠNG PILL (Đồng bộ nút community) */
    .action-pill {
        padding: 8px 18px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        transition: 0.3s;
        border: none;
        cursor: pointer;
        width: 130px;
        justify-content: center;
    }

    .btn-ignore { background: #f1f5f9; color: #64748b; }
    .btn-ignore:hover { background: #e2e8f0; color: #1e293b; }

    .btn-terminate { background: #fff1f2; color: #f43f5e; border: 1px solid rgba(244, 63, 94, 0.1); }
    .btn-terminate:hover { background: #f43f5e; color: white; transform: translateY(-2px); }

    /* 6. TRẠNG THÁI TRỐNG SẠCH SẼ */
    .empty-reports {
        text-align: center;
        padding: 80px 0;
    }
    .empty-reports i { font-size: 50px; color: #10b981; opacity: 0.3; margin-bottom: 20px; }

    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="safety-monitor-container">
    
    <!-- BANNER TRẠNG THÁI -->
    <div class="safety-status-card">
        <div class="status-info">
            <h3>Giám sát nội dung cộng đồng</h3>
            <p>Dữ liệu báo cáo vi phạm được cập nhật trực tiếp từ diễn đàn.</p>
        </div>
        <div style="text-align: right;">
            <?php if(empty($reports)): ?>
                <span style="color: #10b981; font-weight: 800;"><i class="fas fa-check-circle"></i> HỆ THỐNG AN TOÀN</span>
            <?php else: ?>
                <span style="color: #f43f5e; font-weight: 800;"><i class="fas fa-exclamation-triangle"></i> PHÁT HIỆN VI PHẠM</span>
            <?php endif; ?>
        </div>
    </div>

    <!-- DANH SÁCH BÁO CÁO -->
    <div class="reports-wrapper">
        <?php if (!empty($reports)): ?>
        <table class="safety-table">
            <thead>
                <tr>
                    <th style="width: 100px;">Mã số</th>
                    <th>Nội dung bị báo cáo</th>
                    <th>Chi tiết vi phạm</th>
                    <th style="text-align: right;">Xử lý</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $r): ?>
                <tr class="report-row">
                    <td style="color: #94a3b8; font-weight: 700;">#RP-<?= $r['id'] ?></td>
                    <td style="max-width: 350px;">
                        <span class="author-tag">Người đăng: <?= htmlspecialchars($r['author_name']) ?></span>
                        <div class="violation-bubble">
                            "<?= mb_substr(htmlspecialchars($r['post_content']), 0, 150) ?>..."
                        </div>
                    </td>
                    <td>
                        <div style="font-size: 13px; font-weight: 700; color: #1e293b;">Bởi: <?= htmlspecialchars($r['reporter_name']) ?></div>
                        <div class="reason-alert">
                            <i class="fas fa-info-circle"></i> Lý do: <?= htmlspecialchars($r['reason']) ?>
                        </div>
                        <div style="margin-top: 15px;">
                            <span style="font-size: 11px; padding: 4px 10px; border-radius: 50px; background: #fffbeb; color: #b45309; border: 1px solid #fef3c7;">
                                Vi phạm hiện tại: <?= $r['author_warnings'] ?>/3
                            </span>
                        </div>
                    </td>
                    <td style="text-align: right;">
                        <a href="/admin/reports/ignore/<?= $r['id'] ?>" class="action-pill btn-ignore">
                            Bỏ qua
                        </a>
                        <br>
                        <a href="/admin/reports/handle/<?= $r['id'] ?>/delete" 
   onclick="handleSentinelAction(event, this.href)" 
   class="action-pill btn-terminate">
    <i class="fas fa-trash-alt"></i> Xóa & Cảnh cáo
</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div class="empty-reports">
                <i class="fas fa-shield-alt"></i>
                <h3 style="color: #10b981;">Tuyệt vời!</h3>
                <p style="color: #94a3b8;">Không có nội dung nào bị báo cáo vi phạm.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<script>
function handleSentinelAction(event, url) {
    event.preventDefault();

    Swal.fire({
        // Tiêu đề nhỏ gọn, chuyên nghiệp
        title: '<span style="font-size: 18px; font-weight: 800; color: #ff4d4d;">XÁC NHẬN THỰC THI</span>',
        
        // Nội dung thuần Việt, trình bày sạch sẽ bằng HTML inline
        html: `
            <div style="font-size: 14px; line-height: 1.6; color: #94a3b8; margin-top: 10px;">
                Hệ thống sẽ thực hiện lệnh <b style="color: #fff;">Gỡ bài viết</b> 
                và cộng dồn <b style="color: #fff;">01 điểm cảnh cáo</b> cho tài khoản này.
                <br><br>
                <span style="font-size: 12px; opacity: 0.7;">Hành động này không thể hoàn tác.</span>
            </div>
        `,
        
        icon: 'warning',
        iconColor: '#ff4d4d',
        background: '#0f172a', // Màu nền tối của Sentinel
        color: '#fff',
        width: '400px',        // Thu nhỏ chiều rộng lại cho gọn
        padding: '2em',
        
        showCancelButton: true,
        confirmButtonText: 'ĐỒNG Ý XỬ LÝ',
        cancelButtonText: 'HỦY BỎ',
        confirmButtonColor: '#ff4d4d',
        cancelButtonColor: '#475569',
        
        reverseButtons: true,  // Đảo vị trí nút Hủy sang trái cho đúng chuẩn
        borderRadius: '24px',  // Bo tròn mềm mại giống Travel Glass
        backdrop: `rgba(15, 23, 42, 0.7)`, // Làm tối nền phía sau
        
    }).then((result) => {
        if (result.isConfirmed) {
            // Hiệu ứng load nhẹ trước khi chuyển trang cho xịn
            Swal.showLoading();
            window.location.href = url;
        }
    });
}
</script>