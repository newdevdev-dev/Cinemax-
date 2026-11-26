THƯ MỤC POSTER PHIM
===================
Cách 1 (nhanh nhất): đặt ảnh vào đây và đặt tên theo movie_id của phim:
    1.jpg   -> phim có movie_id = 1
    2.png   -> phim có movie_id = 2
    (hỗ trợ .jpg .jpeg .png .webp)

Cách 2: ghi đường dẫn vào cột poster_url trong bảng movies, ví dụ:
    UPDATE movies SET poster_url = 'assets/images/posters/dune2.jpg' WHERE movie_id = 1;

Phim nào chưa có ảnh (hoặc ảnh bị lỗi đường dẫn) sẽ tự hiện poster dự phòng
có tên phim, nên giao diện không bao giờ bị ô trống.
Tỉ lệ ảnh khuyên dùng: 2:3 (ví dụ 600x900).
