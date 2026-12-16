<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>CV Khuất Hằng Phương</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Be+Vietnam+Pro:wght@400;500;600&display=swap">
<style>
:root{--bg:#e6eae3;--paper:#fdfdfb;--side:#3f5e24;--on-side:#f4f7ef;--ink:#20261c;--head:#3f5e24;--line:#c6d0bc;--chip:#eaefe4}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font:15px/1.65 "Be Vietnam Pro",sans-serif;padding:28px 16px}
.cv{max-width:920px;margin:auto;background:var(--paper);display:grid;grid-template-columns:310px minmax(0,1fr);border-radius:4px 4px 28px 4px;overflow:hidden}
aside{background:var(--side);color:var(--on-side);padding:36px 26px}
main{padding:40px 34px;min-width:0}
img{display:block;width:190px;max-width:100%;aspect-ratio:1;object-fit:cover;border-radius:50%;border:8px solid #c6d0bc;margin:0 auto 22px}
h1,h2{font-family:Lora,serif}
h1{font-size:2rem;line-height:1.2;text-align:center;text-transform:uppercase;margin:0}
.role{text-align:center;margin:10px 0 0;font-size:.82rem}
.dob{text-align:center;margin:2px 0 0;font-size:.82rem;opacity:.85}
aside h2{font-size:1.05rem;border-bottom:1px solid #ffffff55;padding-bottom:6px;margin:30px 0 12px}
main h2{font-size:1.35rem;color:var(--head);border-bottom:2px solid var(--line);padding-bottom:6px;margin:0 0 16px}
section+section{margin-top:34px}
ul{margin:0;padding-left:18px}
.contact{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:8px;font-size:.84rem}
.contact span{min-width:0;overflow-wrap:anywhere}
button{font:inherit;font-size:.72rem;color:inherit;background:none;border:1px solid #ffffff66;border-radius:4px;padding:2px 8px;cursor:pointer;flex:none}
.item{display:grid;grid-template-columns:105px minmax(0,1fr);gap:14px;margin-bottom:18px}
.when{font-weight:600;color:var(--head)}
h3{font-size:1rem;margin:0 0 4px;font-weight:600}
.tags{display:flex;flex-wrap:wrap;gap:8px;list-style:none;padding:0}
.tags li{background:var(--chip);padding:5px 12px;border-radius:4px}
@media (max-width:700px){
  .cv{grid-template-columns:minmax(0,1fr)}
  main{padding:30px 22px}
  .item{grid-template-columns:minmax(0,1fr);gap:2px}
}
</style>
</head>
<body>
<div class="cv">
  <aside>
    <img src="anh.jpg" alt="Ảnh chân dung Khuất Hằng Phương">
    <h1>Khuất Hằng Phương</h1>
    <p class="role">Sinh viên Công nghệ Thông tin</p>
    <p class="dob">10-07-2007</p>

    <h2>Liên hệ</h2>
    <div class="contact"><span>0349151597</span><button type="button">Sao chép</button></div>
    <div class="contact"><span>khuathangphuong777@gmail.com</span><button type="button">Sao chép</button></div>
    <div>Nghĩa Đô, Cầu Giấy, Hà Nội</div>

    <h2>Kỹ năng mềm</h2>
    <ul>
      <li>Nhanh nhẹn, hoạt ngôn, cởi mở</li>
      <li>Làm việc nhóm</li>
      <li>Quan sát, tỉ mỉ</li>
      <li>Sắp xếp công việc</li>
      <li>Quản lý thời gian</li>
      <li>Giải quyết vấn đề</li>
      <li>Thành thạo các ứng dụng chỉnh sửa video và ảnh</li>
    </ul>

    <h2>Kỹ năng văn phòng</h2>
    <ul>
      <li>PowerPoint</li>
      <li>Excel</li>
      <li>Word</li>
      <li>Canva</li>
    </ul>
  </aside>

  <main>
    <section>
      <h2>Học vấn</h2>
      <div class="item">
        <div class="when">2025 – Nay</div>
        <div>
          <h3>Đại học Thủ đô Hà Nội</h3>
          <div>Ngành Công nghệ Thông tin</div>
        </div>
      </div>
      <div class="item">
        <div class="when">2022 – 2025</div>
        <div>
          <h3>THPT Phúc Thọ</h3>
          <ul>
            <li>Tốt nghiệp loại Giỏi</li>
            <li>Điểm thi THPT: Toán 7, Văn 9,5, Lý 8</li>
          </ul>
        </div>
      </div>
    </section>

    <section>
      <h2>Kinh nghiệm làm việc</h2>
      <div class="item">
        <div class="when">2025</div>
        <div><h3>Gia sư Toán lớp 11</h3></div>
      </div>
      <div class="item">
        <div class="when">2021 – 2023</div>
        <div>
          <h3>Gia sư tiểu học</h3>
          <div>Dạy kèm lớp 4, 5; luyện viết lớp 3</div>
        </div>
      </div>
    </section>

    <section>
      <h2>Sở thích</h2>
      <ul class="tags">
        <li>Đọc sách kinh tế, tâm lý học, văn học</li>
        <li>Tìm tòi cái mới</li>
        <li>Chụp ảnh, quay dựng video</li>
        <li>Nghe nhạc, chơi game</li>
        <li>Đi dạo, du lịch, ngắm cảnh</li>
        <li>Nấu ăn</li>
        <li>Nhảy</li>
      </ul>
    </section>
  </main>
</div>

<script>
document.querySelectorAll('.contact button').forEach(function (btn) {
  btn.onclick = function () {
    var text = btn.previousElementSibling.textContent;
    navigator.clipboard.writeText(text).then(function () {
      btn.textContent = 'Đã chép';
      setTimeout(function () { btn.textContent = 'Sao chép'; }, 1500);
    });
  };
});
</script>
</body>
</html>