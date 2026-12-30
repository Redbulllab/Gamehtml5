---
slug: cach-giai-game-sudoku
title: Cách giải game sudoku: từ ô đơn tới cặp ứng viên, có ví dụ thật
description: Cách giải game sudoku từng bước: tìm ô chỉ còn một số, tìm chỗ duy nhất của một số, ghi chú ứng viên, cặp số và cách gỡ khi bị kẹt. Có ví dụ trên Classic Sudoku Pro.
date: 2027-01-14T08:00:00+07:00
updated: 2027-01-14T08:00:00+07:00
cover: classic-sudoku-pro
games: classic-sudoku-pro, classic-2048-zen, 3d-mahjong, screw-puzzle
blog_category: guides
categories: puzzle
---
Cách giải game sudoku gồm hai thao tác lặp đi lặp lại: tìm ô chỉ còn đúng một số có thể điền, và tìm số chỉ còn đúng một chỗ trong một hàng, một cột hay một khối 3x3. Khi hai cách đó hết tác dụng, bạn ghi chú các số còn khả năng vào từng ô rồi tìm cặp số khóa nhau để loại bớt ứng viên. Không cần đoán, cũng không cần giỏi toán: sudoku chỉ dùng chữ số như ký hiệu, không có phép cộng trừ nào.

Bài này đi từng bước trên một ván thật: thế Morning Light trong [Classic Sudoku Pro](game:classic-sudoku-pro), game sudoku 9x9 miễn phí trên Gamehot. Mọi ví dụ về hàng, cột và số trong bài đều lấy từ bàn này, có ảnh chụp kèm theo, nên bạn có thể mở game ra và làm theo. Phần cuối nói về thế Moon Terrace mức Expert, nơi các cách cơ bản không còn đủ.

{{games:classic-sudoku-pro,classic-2048-zen,3d-mahjong,screw-puzzle}}

## Game sudoku là gì?

Sudoku là trò đố logic trên lưới 9x9, chia thành 9 khối vuông 3x3. Một số ô đã có sẵn chữ số. Nhiệm vụ của bạn là điền nốt các ô trống sao cho:

- Mỗi hàng có đủ các số từ 1 tới 9, không lặp.
- Mỗi cột có đủ các số từ 1 tới 9, không lặp.
- Mỗi khối 3x3 có đủ các số từ 1 tới 9, không lặp.

Một câu đố sudoku đúng chuẩn chỉ có một lời giải duy nhất. Điều đó có nghĩa là ở bất kỳ thời điểm nào cũng có ít nhất một ô điền được bằng suy luận, không phải đoán. Nếu bạn thấy mình phải "thử đại", nhiều khả năng bạn đã bỏ sót một manh mối ở đâu đó.

Để dễ theo dõi, bài này gọi ô theo hàng và cột: R1C3 là hàng 1 (tính từ trên xuống), cột 3 (tính từ trái sang). Khối được đánh số từ 1 tới 9, đọc từ trái sang phải, từ trên xuống dưới. Khối 3 là khối góc trên bên phải.

## Cách chơi game sudoku trong Classic Sudoku Pro

![Classic Sudoku Pro: màn hình đầu, ô chọn thế 1. Morning Light mức Breezy và nút Chơi](/storage/blog/sudoku-guide/classic-sudoku-pro-man-hinh-chon-the.jpg)

Classic Sudoku Pro có 10 câu đố, mỗi câu có tên riêng và một mức độ: Breezy (dễ), Steady, Tricky và Expert. Danh sách đầy đủ trong ô chọn ở màn hình đầu:

| Số | Tên thế | Mức độ |
|---|---|---|
| 1 | Morning Light | Breezy |
| 2 | Clover Path | Breezy |
| 3 | Orchard Walk | Breezy |
| 4 | Fern Hollow | Steady |
| 5 | Amber Grove | Steady |
| 6 | Hidden Spring | Steady |
| 7 | Moss Garden | Tricky |
| 8 | Quiet Ridge | Tricky |
| 9 | Moon Terrace | Expert |
| 10 | Evergreen | Expert |

Chọn thế rồi bấm Chơi. Phía trên bàn là ba ô Thời gian, Điểm và Sai lầm. Bên dưới là hàng phím số 1 tới 9, rồi bốn nút Ghi chú, Xóa, Hoàn tác và Gợi ý. Nút Gợi ý hiện số lượt còn lại, lúc mới vào là 3.

Điều khiển:

- Máy tính: bấm vào một ô rồi gõ phím số. Phím mũi tên để di chuyển giữa các ô, N để bật tắt ghi chú, Backspace để xóa.
- Điện thoại: chạm ô trống, rồi chạm số ở hàng phím bên dưới.

Luật quan trọng nhất của game: bạn được sai tối đa 3 lần. Sai lần thứ ba là thua thế đó. Vì vậy đoán bừa trong game này rất đắt.

![Cách giải game sudoku: thế Morning Light lúc mới mở, 46 ô cho sẵn, bộ đếm Sai lầm 0/3](/storage/blog/sudoku-guide/cach-giai-game-sudoku-the-morning-light.jpg)

Đây là thế Morning Light lúc mới mở. Bàn có 46 ô cho sẵn, 35 ô trống. Mình sẽ dùng chính bàn này cho các bước dưới.

## Bước 1: tìm ô chỉ còn một số (ô đơn)

Chọn một ô trống, nhìn hàng, cột và khối của nó, gạch đi các số đã xuất hiện. Nếu chỉ còn lại một số, ô đó chắc chắn là số ấy.

Ví dụ ở R7C7 (hàng 7, cột 7):

- Hàng 7 đã có 8, 4, 9, 7, 3, 2. Còn thiếu 1, 5, 6.
- Cột 7 đã có 1, 3, 7, 6, 8. Loại được 1 và 6.
- Chỉ còn 5.

Khi bạn bấm vào một ô, game tô nhạt cả hàng, cột và khối chứa ô đó. Phần tô này chính là vùng bạn cần quét, nên đỡ phải dò bằng mắt.

![Điền ô đơn R7C7 là 5: hàng, cột và khối được tô, game báo Correct placement và cộng 100 điểm](/storage/blog/sudoku-guide/sudoku-o-don-r7c7-so-5.jpg)

Điền đúng, game báo "Correct placement" và cộng 100 điểm. Ở bàn Morning Light lúc đầu có tới 7 ô đơn kiểu này: R3C6 là 4, R4C2 là 2, R4C4 là 4, R5C1 là 4, R6C9 là 4, R7C7 là 5 và R7C9 là 6. Bạn nên điền hết những ô dễ trước, vì mỗi số điền vào lại loại thêm ứng viên ở các ô khác.

### Điền liên tục để ăn combo

Classic Sudoku Pro thưởng thêm điểm khi bạn điền đúng liên tiếp. Ô thứ hai được +125 và ghi "2×", ô thứ ba +150, ô thứ tư +175, từ ô thứ năm trở đi +200 kèm dòng "5× combo". Điền 7 ô đơn ở trên liền một mạch, mình được 1.150 điểm.

![Bảy ô đơn điền liền một mạch: điểm thưởng +125 tới +200, dòng 5× combo, tổng 1.150 điểm](/storage/blog/sudoku-guide/sudoku-combo-diem-thuong.jpg)

Điểm thưởng này là lý do nên quét tìm hết các ô chắc chắn rồi mới điền một loạt, thay vì vừa nghĩ vừa điền lắt nhắt.

## Bước 2: tìm chỗ duy nhất của một số

Cách thứ hai đi theo hướng ngược lại. Thay vì hỏi "ô này là số mấy", bạn chọn một số rồi hỏi "trong hàng này (hoặc cột, hoặc khối), số đó còn đặt được ở đâu".

Ví dụ với số 3 ở hàng 2 của Morning Light. Hàng 2 có các ô trống ở cột 3, 4, 5, 7 và 8.

- Cột 4 đã có số 3 (ở R5C4), nên R2C4 không thể là 3.
- R2C5 nằm trong khối 2, mà khối 2 đã có 3 ở R1C6. Loại.
- R2C7 và R2C8 nằm trong khối 3, khối này đã có 3 ở R3C7. Loại cả hai.
- Chỉ còn R2C3.

Vậy R2C3 là 3, dù nếu chỉ nhìn riêng ô đó thì nó còn tới bốn khả năng (2, 3, 4, 7). Đây là lý do bạn cần cả hai cách: có ô nhìn từ bản thân thì mù mờ, nhưng nhìn từ phía con số thì rõ.

Trên cùng bàn này còn nhiều chỗ như vậy. Số 8 ở hàng 3 chỉ vào được R3C8. Số 1 ở hàng 7 chỉ vào được R7C8.

Mẹo quét nhanh: lấy từng số từ 1 tới 9, nhìn số đó xuất hiện ở đâu trên bàn, rồi xét từng khối còn thiếu số đó. Số nào đã có 6, 7 lần trên bàn thì chỉ còn vài chỗ, dễ tìm nhất.

## Bước 3: ghi chú ứng viên

Khi cả hai cách trên không cho thêm ô nào, bạn cần ghi chú. Ghi chú là viết nhỏ vào góc ô những số còn có thể điền. Trong Classic Sudoku Pro, bấm Ghi chú (hoặc phím N) để bật chế độ này. Nút chuyển sang màu xanh đậm và dòng trạng thái báo "Pencil notes on". Lúc này gõ số nào thì số đó hiện nhỏ trong ô thay vì được điền chính thức.

![Chế độ Ghi chú bật: ứng viên 2 và 4 ghi ở R1C3, R1C9 và R2C7](/storage/blog/sudoku-guide/sudoku-ghi-chu-ung-vien-2-4.jpg)

Trong ảnh, mình ghi 2 và 4 vào ba ô R1C3, R1C9 và R2C7. Hàng 1 chỉ còn thiếu 2 và 4, nên R1C3 và R1C9 đều là 2 hoặc 4. R2C7 cũng chỉ còn 2 hoặc 4.

Không phải lúc nào cũng nên ghi chú cả bàn. Ở các thế dễ, bạn chỉ cần ghi cho những ô đang làm bạn phân vân. Ở thế khó, ghi đầy đủ từ đầu lại nhanh hơn, vì các kỹ thuật ở bước 4 cần nhìn thấy ứng viên.

## Bước 4: cặp số khóa nhau

Nhìn lại ảnh ghi chú. R1C9 và R2C7 cùng nằm trong khối 3, và cả hai chỉ có 2 hoặc 4. Hai ô, hai số. Dù chưa biết ô nào là 2, ô nào là 4, bạn biết chắc số 2 và số 4 của khối 3 đã bị hai ô này giữ.

Kết quả là mọi ô khác trong khối 3 được gạch 2 và 4 ra khỏi ứng viên:

- R2C8 trước đó là {4, 6}. Bỏ 4, còn 6. Vậy R2C8 là 6.
- R3C8 trước đó là {4, 6, 8}. Bỏ 4, còn {6, 8}.

Kỹ thuật này gọi là cặp lộ (naked pair). Mở rộng ra, ba ô trong cùng một hàng, cột hay khối mà ứng viên của chúng chỉ gồm ba số thì ba số đó cũng bị khóa trong ba ô (bộ ba lộ).

Có một kỹ thuật họ hàng gọi là khóa theo hàng hoặc cột (pointing). Nếu trong một khối, mọi ô còn có thể chứa số 7 đều nằm trên cùng một hàng, thì số 7 của hàng đó chắc chắn nằm trong khối này. Bạn gạch 7 khỏi các ô còn lại của hàng đó, ở các khối khác.

## Bước 5: khi sai thì game báo thế nào

Mình cố tình điền 9 vào R2C8 (đúng ra là 6) để xem game xử lý ra sao.

![Điền sai số 9 vào R2C8: các số 9 xung đột hiện màu đỏ, Sai lầm tăng lên 1/3](/storage/blog/sudoku-guide/sudoku-dien-sai-bao-xung-dot.jpg)

Ô điền sai hiện chữ đỏ trên nền hồng. Các số 9 đang xung đột với nó (R2C1 cùng hàng, R4C8 cùng cột, R3C9 cùng khối) cũng đỏ theo. Dòng trạng thái báo "Conflict in a row, column, or box", ô Sai lầm tăng lên 1/3.

Mỗi lỗi như vậy tốn một trong ba mạng, nên đừng điền một ô khi bạn chưa chứng minh được nó. Số sai vẫn nằm trên bàn, bạn dùng Hoàn tác hoặc Xóa để gỡ ra.

## Bước 6: dùng gợi ý đúng lúc

Nút Gợi ý điền đáp án đúng cho ô bạn đang chọn. Mình chọn R8C1 rồi bấm Gợi ý: ô được điền 6, dòng trạng thái báo "Hint placed", số gợi ý còn lại giảm từ 3 xuống 2. Điểm vẫn giữ ở 1.150, không cộng thêm.

![Dùng Gợi ý ở R8C1: game điền số 6, báo Hint placed, lượt gợi ý còn 2](/storage/blog/sudoku-guide/sudoku-dung-goi-y-r8c1.jpg)

Vì chỉ có 3 lượt mỗi thế, nên để dành gợi ý cho lúc bạn đã kẹt thật và một lần đoán sai có thể làm thua cả thế. Chọn ô có ít ứng viên nhất để dùng gợi ý thường mở được nhiều ô khác nhất.

## Cách giải game sudoku khi bị kẹt

Kẹt là chuyện bình thường, kể cả với người chơi lâu. Thứ tự mình thường làm khi không thấy ô nào điền được:

1. Quét lại từng số từ 1 tới 9 theo bước 2. Phần lớn lần "kẹt" là do bỏ sót một chỗ duy nhất.
2. Kiểm tra lại ghi chú. Sau mỗi số điền vào, các ghi chú trong cùng hàng, cột, khối phải được gạch bớt. Ghi chú cũ chưa cập nhật là nguồn kẹt phổ biến nhất.
3. Tìm ô chỉ còn hai ứng viên, rồi xem có ô nào khác trong cùng hàng, cột, khối có đúng hai ứng viên đó không (cặp lộ).
4. Với mỗi khối, xem các ứng viên của từng số có dồn về một hàng hay một cột không (pointing).
5. Nếu vẫn kẹt, dùng một lượt Gợi ý vào ô có ít ứng viên nhất.

Đừng thử điền một số "xem sao" trong Classic Sudoku Pro. Với giới hạn 3 lỗi, mỗi lần đoán là bạn đặt cược một phần ba mạng.

## Thế Expert khác gì thế dễ

![Thế Expert Moon Terrace trong Classic Sudoku Pro: chỉ 28 ô cho sẵn](/storage/blog/sudoku-guide/sudoku-the-expert-moon-terrace.jpg)

Moon Terrace là thế số 9, mức Expert. Bàn chỉ có 28 ô cho sẵn, so với 46 ô ở Morning Light. Ít số hơn nghĩa là mỗi hàng, cột, khối cho ít manh mối hơn.

Ở thế này, lúc mở bàn không có ô đơn nào cả. Chỉ có một chỗ duy nhất: số 1 ở hàng 4 chỉ vào được R4C7. Mình thử giải Moon Terrace chỉ bằng bước 1 và bước 2: điền được 7 ô rồi đứng hẳn, còn 46 ô trống. Từ đó trở đi phải ghi chú cả bàn và dùng tới cặp lộ, pointing.

Nếu bạn mới chơi, đi lần lượt từ Morning Light trở đi. Các thế Breezy để quen hai cách tìm ô cơ bản, Steady và Tricky để tập ghi chú, rồi mới tới Moon Terrace và Evergreen.

## Mẹo nhỏ khi chơi sudoku trên điện thoại

- Chạm ô trước rồi mới chạm số. Dòng chữ nhỏ phía trên hàng phím số nhắc bạn bước tiếp theo, ví dụ "Choose a digit" khi đã chọn ô.
- Màn hình nhỏ dễ chạm nhầm ô bên cạnh. Trước khi chạm số, nhìn ô đang chọn có viền đậm đúng chỗ chưa.
- Ghi chú trên điện thoại rất nhỏ, nên chỉ ghi cho những ô thật sự cần.
- Nút Tạm dừng nằm ngay dưới hàng nút công cụ, tiện khi bạn phải bỏ dở giữa chừng.

## Chơi tiếp các game giải đố khác

Nếu bạn thích kiểu suy luận này, bài [9 game giải đố online miễn phí](post:puzzle-games) giới thiệu các game cùng thể loại trên site, kể cả Classic Sudoku Pro. Thích con số thì có [Classic 2048 Zen](game:classic-2048-zen), ghép các ô số trên lưới 4x4. Muốn đổi sang kiểu tìm cặp thì đọc [cách chơi game mahjong](post:mahjong-solitaire-guide) cho người mới, rồi thử [3D Physics Mahjong](game:3d-mahjong). Còn [Screw Jam: Unbolt Everything](game:screw-puzzle) là game tháo ốc cần tính thứ tự, có bài [hướng dẫn game vặn ốc vít 3D](post:screw-puzzle-3d) riêng. Toàn bộ game cùng loại nằm trong mục [game giải đố](category:puzzle).

## Câu hỏi thường gặp

### Game sudoku là gì?

Sudoku là trò đố logic trên lưới 9x9. Bạn điền số 1 tới 9 vào các ô trống sao cho mỗi hàng, mỗi cột và mỗi khối 3x3 đều có đủ 9 số, không lặp. Không cần tính toán, chỉ cần suy luận.

### Cách chơi game sudoku cho người mới bắt đầu?

Bắt đầu ở thế dễ như Morning Light trong Classic Sudoku Pro. Tìm các ô chỉ còn một số có thể điền, rồi tìm các số chỉ còn một chỗ trong một hàng, cột hoặc khối. Hai cách này đủ để giải hết các thế Breezy.

### Cách giải game sudoku khó khi bị kẹt?

Ghi chú tất cả ứng viên, rồi tìm cặp lộ (hai ô trong cùng một vùng chỉ có cùng hai số) và pointing (ứng viên của một số trong khối dồn về một hàng hoặc cột). Trước đó, nhớ quét lại từng số từ 1 tới 9, vì phần lớn lần kẹt là do bỏ sót.

### Sudoku có phải đoán không?

Không. Một câu đố đúng chuẩn luôn giải được bằng suy luận. Trong Classic Sudoku Pro, đoán còn đắt hơn vì sai 3 lần là thua thế.

### Chơi Classic Sudoku Pro có cần tài khoản không?

Không. Mở game là chơi được ngay với tư cách khách, trên máy tính hay điện thoại. Tài khoản miễn phí chỉ dùng để lưu XP, cấp độ và huy hiệu.

### Dùng gợi ý có bị trừ điểm không?

Khi mình dùng một lượt gợi ý, điểm giữ nguyên, không cộng không trừ, và số lượt gợi ý giảm từ 3 xuống 2. Bạn chỉ mất cơ hội nhận điểm cho ô đó.

Đọc tiếp: [Game trí nhớ và logic cho người lớn: 8 game chơi trên web](post:memory-brain-games).

