---
slug: co-caro-5-chan-2-dau
title: Game cờ caro 5 chặn 2 đầu: luật, cách thắng và chơi với máy
description: Game cờ caro 5 chặn 2 đầu là gì, khác caro thường ở đâu, cách tạo bốn mở và nước đôi để thắng. Kèm hướng dẫn Gomoku AI Pro, cờ caro bàn 15 x 15 đánh với máy.
date: 2026-12-21
updated: 2026-12-21
cover: gomoku-ai-pro
games: gomoku-ai-pro, chess-game, chinese-chess-solo, xiangqi-endgame-pro
blog_category: guides
categories: co
---
Game cờ caro 5 chặn 2 đầu là kiểu caro mà bạn phải xếp được 5 quân liền nhau, nhưng nếu cả hai đầu của hàng 5 đó đã bị quân đối phương chặn thì hàng đó không được tính thắng. Vì vậy người chơi theo luật này luôn nhắm tới hàng "mở", tức hàng còn ít nhất một đầu trống, và cách thắng chắc nhất là tạo bốn mở (bốn quân liền, hai đầu đều trống) hoặc một nước đi tạo hai mối đe dọa cùng lúc.

Trên Gamehot, bạn tập caro với [Gomoku AI Pro](game:gomoku-ai-pro): bàn 15 x 15, đánh với máy chạy ngay trong trình duyệt, 10 màn từ Beginner tới Grandmaster. Có một điểm cần biết trước: game này dùng luật gomoku thường, 5 quân liền là thắng, kể cả khi hai đầu đã bị chặn. Mình đã thử và có ảnh chụp ở phần dưới. Bài này giải thích cả hai luật, cách chơi game và các thế cờ giúp bạn thắng dù chơi theo luật nào.

Game miễn phí, chơi ngay với tư cách khách, không cần tải.

{{games:gomoku-ai-pro,chess-game,chinese-chess-solo,xiangqi-endgame-pro}}

## Luật cờ caro 5 chặn 2 đầu là gì?

![Game cờ caro 5 chặn 2 đầu Gomoku AI Pro: màn hình đầu với bàn 15 x 15 và danh sách chọn màn](/storage/blog/gomoku-5-in-a-row/game-co-caro-5-chan-2-dau-gomoku-ai-pro.jpg)

Cờ caro ở Việt Nam thường chơi trên giấy kẻ ô, hai người lần lượt đánh X và O, ai có 5 quân liền nhau theo hàng ngang, dọc hoặc chéo trước thì thắng. Trên máy, caro thường được gọi bằng tên quốc tế là gomoku, với quân đen và trắng đặt trên giao điểm.

Luật "chặn 2 đầu" thêm một điều kiện: hàng 5 của bạn không được bị quân đối phương bịt ở cả hai đầu. Ví dụ:

- `_ X X X X X _`: hàng 5 mở hai đầu, thắng.
- `O X X X X X _`: bị chặn một đầu, vẫn thắng.
- `O X X X X X O`: bị chặn cả hai đầu, theo luật chặn 2 đầu thì không thắng, ván tiếp tục.

Người chơi caro trên giấy dùng luật này để hạn chế lợi thế của người đi trước và khiến việc phòng thủ có ý nghĩa hơn. Ở nhiều nhóm, người ta còn thỏa thuận thêm luật hàng 6 (sáu quân liền) có tính hay không. Không có một bộ luật caro chuẩn duy nhất, nên trước ván nên hỏi nhau cho rõ.

### Gomoku AI Pro có áp dụng luật chặn 2 đầu không?

Không. Mô tả game ghi rằng ai xếp đủ 5 viên liền theo hàng ngang, dọc hoặc chéo trước thì thắng, và mình đã kiểm tra trên bàn. Ở màn Hidden Fork, mình tạo hàng 5 quân đen từ F8 tới K8 trong khi E8 và L8 đều là quân trắng, tức là bị chặn cả hai đầu. Game vẫn báo "Five in a row. Stage cleared" và cộng điểm qua màn.

Nghĩa là khi chơi Gomoku AI Pro, bạn có thêm một cách thắng mà luật chặn 2 đầu không cho phép: lấp kín một hàng 5 giữa hai quân đối phương. Máy cũng có cách thắng đó, nên đừng bỏ qua những hàng bốn của máy chỉ vì nó đã bị chặn một đầu.

Nếu bạn muốn tập theo đúng luật chặn 2 đầu, cứ tự đặt luật cho mình: chỉ tính thắng khi hàng 5 còn ít nhất một đầu trống. Các thế cờ bên dưới (bốn mở, ba mở, nước đôi) đều cho bạn hàng 5 có đầu trống, nên dùng được cho cả hai luật.

## Cách chơi Gomoku AI Pro

Màn hình đầu ghi "Câu lạc bộ năm trong một hàng" (bản tiếng Anh: The Five-in-a-Row Club), một danh sách chọn màn và nút Chơi. Góc dưới ghi Bảng 15×15 và AI ngoại tuyến: máy chạy ngay trong trình duyệt của bạn.

Điều khiển:

- Máy tính: bấm chuột vào một giao điểm trống để đặt quân.
- Điện thoại: chạm vào giao điểm trống.
- Bạn cầm quân đen, máy cầm quân trắng. Bàn có tọa độ cột A tới P (bỏ chữ I) và hàng 1 tới 15, nên dễ ghi lại thế cờ.
- Dưới bàn có nút Tạm dừng. Khi thắng, game hiện ba nút Giai đoạn tiếp theo, Chơi lại và Chọn màn.

Mỗi lần đặt quân tạo thế tốt, điểm tăng lên. Ở màn Hidden Fork, điểm của mình đi từ 0 lên 150 sau nước đầu, 300 sau nước thứ hai, và 1.350 khi qua màn. Mỗi ván ngắn, thua thì bấm Chơi lại ngay.

## 10 màn và gợi ý của từng màn

![Màn 10 The Final Stone cấp Grandmaster: cụm quân đen trắng có sẵn trên bàn và gợi ý tìm mối đe dọa thứ hai](/storage/blog/gomoku-5-in-a-row/gomoku-ai-pro-man-the-final-stone.jpg)

Mười màn chia theo sáu cấp, máy nhìn xa hơn và phòng thủ chặt hơn ở mỗi cấp. Nhiều màn bắt đầu với vài quân đã có sẵn trên bàn, nên bạn vào giữa một thế cờ thay vì bàn trống. Mỗi màn có một dòng gợi ý (viết bằng tiếng Anh cả ở giao diện tiếng Việt), mình dịch lại trong bảng:

| Màn | Tên | Cấp | Gợi ý trong game |
|---|---|---|---|
| 01 | First Light | Beginner | Xây một hàng mà hai đầu đều trống |
| 02 | Crossing Paths | Beginner | Kéo dài qua trung tâm trước khi dàn ra |
| 03 | Open Sky | Apprentice | Tìm ba quân còn chỗ ở cả hai đầu |
| 04 | Sidewind | Apprentice | Một đường chéo có thể biến nước đi lặng lẽ thành mối đe dọa |
| 05 | Hidden Fork | Challenger | Tạo hai hàng ba mở bằng cùng một nước |
| 06 | Quiet Defense | Challenger | Chặn hàng ba của đối thủ trước khi nó lớn lên |
| 07 | Twin Rivers | Expert | Tìm giao điểm nối được hai kế hoạch |
| 08 | Turning Tide | Expert | Một nước ép buộc có thể câu thêm thời gian để phòng thủ |
| 09 | Ember Line | Master | Kiểm tra hai đầu của mọi hàng bốn trước khi đi |
| 10 | The Final Stone | Grandmaster | Đọc nước đáp của máy, rồi tìm mối đe dọa thứ hai |

Màn 1 bắt đầu với bàn trống. Từ màn 2, bàn có sẵn quân: Crossing Paths có một quân đen và một quân trắng, Hidden Fork có bốn quân đen xếp hình chữ thập chừa ô giữa và năm quân trắng bên cạnh, The Final Stone có cả cụm quân hai bên đan vào nhau. Đọc bảng gợi ý từ trên xuống, bạn thấy nó cũng là một giáo trình caro thu gọn: hàng mở, ba mở, nước đôi, phòng thủ, nước ép.

## Các thế cờ caro cần biết

Phần này dùng các tên gọi quen thuộc của người chơi caro. Chúng giúp bạn thắng cả khi chơi luật thường lẫn luật chặn 2 đầu.

### Hai, ba, bốn: mở và bị chặn

- Ba mở: ba quân liền, hai đầu trống, ví dụ `_ X X X _`. Nếu đối phương không chặn, nước sau bạn có bốn mở. Mô tả game nói thẳng: một hàng ba mở buộc đối phương phải trả lời.
- Ba bị chặn: một đầu đã có quân đối phương, ví dụ `O X X X _`. Ít nguy hiểm, vì thêm một quân chỉ thành bốn bị chặn.
- Bốn mở: bốn quân liền, hai đầu trống, `_ X X X X _`. Đối phương chỉ chặn được một đầu, bạn đi đầu còn lại là thắng. Đây là thế thắng chắc.
- Bốn bị chặn: `O X X X X _`. Đối phương phải chặn ngay đầu còn lại, nếu không là thua. Nó không thắng ngay nhưng ép đối phương đi đúng chỗ bạn muốn.
- Ba gãy: `X X _ X` với hai đầu trống. Trông thưa nhưng mạnh không kém ba liền, và hay bị bỏ sót.

### Nước đôi: cách thắng phổ biến nhất

Mẹo thứ hai trong mô tả game là tìm một nước tạo hai mối đe dọa cùng lúc. Đối phương chỉ chặn được một, mối đe dọa còn lại thành bốn mở hoặc thành hàng 5. Các kiểu nước đôi hay gặp:

- Ba ba (hai hàng ba mở cùng lúc), đúng như gợi ý của màn Hidden Fork.
- Bốn ba: một hàng bốn bị chặn và một hàng ba mở. Đối phương buộc phải chặn bốn, bạn biến ba thành bốn mở.
- Bốn bốn: hai hàng bốn cùng lúc, đối phương chỉ chặn được một.

Lưu ý: một số luật caro thi đấu cấm người đi trước đánh nước ba ba. Gomoku AI Pro không nói gì về luật cấm này, và mình đánh nước ba ba ở Hidden Fork vẫn hợp lệ.

## Ví dụ thắng màn Hidden Fork từng bước

![Màn Hidden Fork sau nước H8: quân đen tạo hai hàng ba mở hình chữ thập, máy đáp ở L8](/storage/blog/gomoku-5-in-a-row/gomoku-ai-pro-hidden-fork-nuoc-doi-h8.jpg)

Màn Hidden Fork bắt đầu với bốn quân đen ở H9, G8, J8 và H7, ôm quanh ô H8 còn trống. Năm quân trắng nằm phía bên phải.

1. Mình đặt quân đen ở H8. Nước này tạo cùng lúc hàng dọc H7, H8, H9 và hàng ngang G8, H8, J8, cả hai đều là ba mở. Đó chính là nước đôi mà gợi ý nói tới. Máy không chặn hàng nào mà đặt quân trắng ở L8, phía bên phải hàng ngang, cách J8 một ô.
2. Mình đặt F8. Hàng ngang thành F8, G8, H8, J8: bốn quân, đầu trái E8 trống, đầu phải K8 cũng trống. Bốn mở. Máy chặn E8.
3. Mình đặt K8, đủ năm quân F8 tới K8.

![Hàng bốn đen F8 tới J8 sau khi máy chặn đầu trái ở E8, đầu K8 vẫn trống](/storage/blog/gomoku-5-in-a-row/gomoku-ai-pro-bon-mo-bi-chan-e8.jpg)

Ở bước 3, hàng 5 nằm giữa E8 trắng và L8 trắng, tức bị chặn hai đầu. Gomoku AI Pro vẫn tính thắng. Theo luật chặn 2 đầu, ván này chưa xong, và mình vẫn còn hàng dọc H7, H8, H9 để tiếp tục tấn công lên H10 hoặc xuống H6. Đây là lý do nước đôi quan trọng: một mối đe dọa bị vô hiệu thì còn mối kia.

![Gomoku AI Pro báo Five in a row, qua màn 5 với 1.350 điểm](/storage/blog/gomoku-5-in-a-row/gomoku-ai-pro-five-in-a-row-qua-man.jpg)

## Thứ tự suy nghĩ trước mỗi nước

Phần lớn ván thua là do bỏ sót một bước kiểm tra chứ không phải do thiếu nước hay. Trước mỗi quân, mình đi qua danh sách này theo thứ tự:

1. Mình có thể tạo hàng 5 ngay không? Có thì đánh luôn.
2. Máy có hàng bốn nào không, dù mở hay bị chặn một đầu? Chặn ngay. Nhớ kiểm tra cả hai đầu như gợi ý màn Ember Line.
3. Máy có ba mở hoặc ba gãy không? Chặn, ưu tiên điểm chặn cũng giúp hàng của mình.
4. Mình có nước đôi không: ba ba, bốn ba hay bốn bốn? Có thì đánh.
5. Mình có thể tạo bốn bị chặn để ép máy, rồi nước sau thành nước đôi không?
6. Nếu không có gì ở trên, đặt quân vào giao điểm nằm trên hai hàng tiềm năng của mình. Đó là ý của gợi ý màn Twin Rivers: tìm giao điểm nối được hai kế hoạch.

Bước 2 và 3 đứng trước bước tấn công vì nếu bỏ qua, máy sẽ thắng trước bạn.

## Khai cuộc caro

Ở màn First Light, bàn trống, hãy bắt đầu ở hoặc gần trung tâm. Quân ở giữa phát triển được cả tám hướng, quân sát mép mất một nửa. Màn Crossing Paths có sẵn một quân đen và một quân trắng ở giữa bàn, và gợi ý "kéo dài qua trung tâm trước khi dàn ra" là lời khuyên dùng được cho mọi ván: gom quân thành cụm trước, có hai ba hàng rồi mới tỏa ra.

## Mẹo đánh caro với máy

- Trước khi tấn công, kiểm tra máy có hàng bốn nào phải chặn không. Đây là mẹo thứ ba trong mô tả game, và là lỗi mình mắc nhiều nhất ở các màn Expert.
- Chặn ba mở của máy ngay khi nó xuất hiện. Đợi tới khi nó thành bốn mở thì đã muộn. Màn Quiet Defense dạy đúng điều này.
- Đánh gần trung tâm và gần quân mình. Quân đặt xa không góp vào hàng nào.
- Khi chặn, chọn điểm chặn cũng giúp hàng của mình. Một nước vừa thủ vừa công là nước tốt nhất trên bàn caro.
- Dùng nước ép. Bốn bị chặn buộc máy phải đi một chỗ cố định, bạn có thêm một nước để chuẩn bị nước đôi. Gợi ý của màn Turning Tide nói về chuyện này.
- Đếm cả hàng chéo. Máy và người đều hay sót đường chéo, gợi ý màn Sidewind cũng nhắc vậy.
- Ở Gomoku AI Pro, nhớ rằng hàng 5 bị chặn hai đầu vẫn thắng. Một hàng có khoảng trống ở giữa như `O O _ O O` vẫn thành 5 khi máy lấp ô giữa, dù hai đầu đã bị bạn chặn.

## Game cờ caro nhiều ô và cờ caro 2 người

Caro trên giấy không có giới hạn ô, còn caro trên máy thường dùng bàn cố định. Gomoku AI Pro dùng bàn 15 x 15, cỡ bàn chuẩn của gomoku. Nếu bạn quen chơi tic-tac-toe 3 x 3, đây là bước nhảy lớn: 225 giao điểm, đủ chỗ cho nhiều hướng tấn công cùng lúc.

Về cờ caro 2 người: Gomoku AI Pro chỉ có đối thủ là máy, không có chế độ hai người cùng máy hay online. Muốn đấu với bạn bè, hai người có thể thay phiên đánh cùng một màn với máy, ai qua được màn cao hơn thì thắng. Nếu cần một game cờ hai người ngồi cùng máy thật sự, [Chess Game](game:chess-game) có chế độ 2P cục bộ cho cờ vua, và bài [game 2 người chơi trên máy tính](post:two-player-games) liệt kê đủ các game hai người cùng máy trên site.

Nếu thích cờ có chiều sâu hơn, bài [game cờ tướng với máy](post:xiangqi-vs-computer) hướng dẫn [Chinese Chess Solo](game:chinese-chess-solo) và [Xiangqi Endgame Puzzles](game:xiangqi-endgame-pro). Các game cờ khác nằm trong mục [game cờ](category:co).

## Câu hỏi thường gặp

### Cờ caro chặn 2 đầu khác cờ caro thường thế nào?

Caro thường tính thắng mọi hàng 5. Caro chặn 2 đầu không tính hàng 5 bị quân đối phương bịt cả hai đầu. Muốn thắng chắc theo luật này, bạn cần hàng 5 còn ít nhất một đầu trống.

### Gomoku AI Pro có luật chặn 2 đầu không?

Không. Mình đã tạo hàng 5 bị chặn cả hai đầu ở màn Hidden Fork và game vẫn tính qua màn.

### Có chơi cờ caro 2 người trên Gamehot được không?

Gomoku AI Pro chỉ đánh với máy. Hai người có thể thi xem ai qua màn cao hơn, hoặc chơi Chess Game ở chế độ 2P cục bộ nếu muốn đấu trực tiếp.

### Bàn cờ caro trong game có bao nhiêu ô?

Bàn 15 x 15, tức 225 giao điểm, cột A tới P (bỏ chữ I) và hàng 1 tới 15.

### Cách thắng cờ caro nhanh nhất là gì?

Tạo nước đôi: một nước đi tạo hai mối đe dọa cùng lúc, như hai hàng ba mở hoặc một hàng bốn và một hàng ba mở. Máy chỉ chặn được một.

### Chơi trên điện thoại được không?

Được. Chạm vào giao điểm trống để đặt quân. Game miễn phí và chơi ngay trên trình duyệt.

Đọc tiếp: [Chơi cờ với máy: cờ vua, cờ tướng, caro, cờ cá ngựa](post:board-games-vs-ai).

