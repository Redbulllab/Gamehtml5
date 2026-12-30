---
slug: cach-giai-game-day-hop-sokoban
title: Cách giải game đẩy hộp sokoban: đừng để thùng kẹt trong góc
description: Cách giải game đẩy hộp sokoban và xếp khối trượt klotski: nhận ra thế kẹt trước khi đẩy, tính ngược từ ô đích và tập chừa ô trống cho nước đi sau.
date: 2027-02-13T08:00:00+07:00
updated: 2027-02-13
cover: classic-sokoban-box
games: classic-sokoban-box, paper-maze-klotski, car-klotski-3d
blog_category: guides
categories: puzzle, casual
---
Cái thùng cuối cùng rồi. Ô đích sáng ngay gần đó, anh em hăm hở đẩy thêm một cú cho nhanh. Thùng trôi tuột vào góc tường. Đi vòng lên, đi vòng xuống, không có phía nào đứng được để đẩy nó ra, mà game thì không cho kéo.

Sokoban làm người ta bực đúng chỗ đó: thua từ lúc nào không hay. Không có tiếng nổ, không có chữ thất bại to đùng. Ván cứ nằm im như thế cho tới khi mình tự nhận ra là hết đường. Mấy trò trượt khối họ klotski cũng vậy, đẩy loanh quanh mãi rồi quay về đúng thế cũ.

Gỡ thế nào? Câu trả lời ngắn: trước mỗi cú đẩy, hỏi xem sau đó thùng còn đẩy tiếp được về đích không. Không đẩy thùng vào góc trống, không đẩy sát tường nếu trên tường đó không có ô đích. Và khi bí, lùi vài nước thay vì làm lại từ đầu.

![Màn Receiving Bay có một thùng gỗ nằm giữa người đẩy và ô đích phát sáng](/images/blog/sokoban-receiving-bay-day-mot-thung.webp)

*Màn đầu chỉ cần một cú đẩy sang phải, anh em dùng nó để làm quen nút trước đã.*

## Cách giải game đẩy hộp sokoban trong một phút đọc

Luật có hai điều: chỉ đẩy không kéo, mỗi lần một thùng. Vì vậy mọi nước đẩy đều khó đảo ngược. Cách giải là xác định ô đích nào khó tới nhất, chừa đường cho nó, và đẩy từng thùng sao cho người vẫn còn chỗ đứng phía sau để đẩy tiếp.

Bảng này là hồ sơ người chơi cho ba game đẩy và trượt trong bài. Anh em xem thử mình có hợp không.

| Mục | Gợi ý |
|---|---|
| Độ tuổi | Chừng 7 tuổi trở lên, mốc mình ước vì luật dễ còn tính trước thì khó |
| Hợp gu | Thích tính trước nhiều nước, không ngại đi lại, ưa yên tĩnh |
| Mỗi ván | Ước chừng 1 đến 10 phút một màn, càng về sau càng lâu |
| Thiết bị | Máy tính dùng phím mũi tên hoặc kéo chuột, điện thoại vuốt hoặc kéo |
| Tắt tiếng, tạm dừng | Sokoban có nút Tắt tiếng và Tạm dừng, hai game klotski có nút tạm dừng trên màn |

Khoảng thời gian trên là mình ước chừng, người quen thể loại đi nhanh hơn nhiều.

## Giải từng loại: thùng kho, khối giấy và bãi xe

Ba trò nhìn khác nhau nhưng cùng một gốc: chỗ trống là tài nguyên. Sokoban cho một người đẩy thùng vào ô đích. Klotski giấy cho trượt khối để đưa lữ khách ra cổng. Bãi xe 3D cho xe chạy tiến lùi theo làn. Hiểu chỗ trống nằm đâu là giải được quá nửa.

Mình đi lần lượt, bắt đầu từ thế chết trong sokoban vì đây là thứ gây bực nhiều nhất.

### Ba thế kẹt phải nhận ra trước khi đẩy

Thế kẹt thứ nhất là thùng vào góc hai bức tường mà góc đó không phải ô đích. Thứ hai là thùng áp một bức tường thẳng mà dọc tường đó không có đích. Thứ ba là hai thùng dính nhau cạnh tường. Cả ba đều không còn cách đẩy ra, chỉ có thể lùi.

Lý do rất cơ học. Muốn đẩy thùng sang trái thì người phải đứng bên phải nó và bên trái còn trống. Thùng áp tường trên thì không ai đứng được phía trên để đẩy xuống. Nó chỉ còn trượt ngang dọc theo tường, mãi mãi.

Hai thùng sát nhau bên tường thì chẳng cái nào nhúc nhích được, vì đẩy ngang vướng cái bên cạnh, còn đẩy ra khỏi tường không có chỗ đứng. Dấu hiệu nên nhớ: một cụm 2x2 toàn thùng và tường là đáng báo động, trừ khi các thùng đó đã đúng đích.

Trước khi đẩy, nhìn vào ô thùng sẽ tới chứ đừng nhìn ô nó đang đứng. Thói quen nhỏ này bắt được phần lớn lỗi.

### Sokoban cổ điển: mười kho, tính từ thùng khó nhất

[Classic Sokoban](game:classic-sokoban-box) có mười màn kho, từ Receiving Bay bé xíu, qua Corner Office, Twin Docks tới Cold Storage, Night Shift và Dispatch Vault. Thanh trên cùng đếm thùng đã vào đích, số nước đi và điểm. Thùng vào đúng chỗ sẽ đổi hình dạng, liếc qua là biết còn mấy cái.

Cách mình khuyên là tính ngược. Chọn ô đích nằm sâu nhất hoặc bị tường bao nhiều nhất, thùng đó thường phải vào trước, nếu không những thùng khác sẽ chắn lối. Rồi lần từ đích ra: để đẩy được cú cuối, người cần đứng ở đâu, và đi tới đó bằng đường nào.

Máy tính đi bằng phím mũi tên, Z hoàn tác, R chơi lại, Esc tạm dừng. Điện thoại thì vuốt trên bàn, trên ảnh còn có bộ bốn nút mũi tên ở đáy màn cho ai không thích vuốt. Undo là trợ thủ rẻ nhất ở đây.

Chỗ mình chê nhẹ là chữ trên màn dịch hơi ngộ, ví dụ ô đếm thùng ghi "Đã đóng cửa". Hiểu đó là số thùng đã vào dock thì mọi thứ ổn.

### Mê cung giấy klotski: trượt khối đưa lữ khách ra cổng

Ở [Paper Maze Klotski](game:paper-maze-klotski), bàn rộng bốn cột năm hàng, lữ khách vàng chiếm 2x2 và phải xuống được cổng ở đáy. Không ai đẩy cả, anh em kéo từng khối vào ô trống. Mười level, level đầu chỉ cần hai nước, các bàn sau chật hơn hẳn.

![Bàn Lantern Gate với lữ khách vàng ở giữa và một khối hoa chắn đường xuống cổng](/images/blog/klotski-giay-lantern-gate-menh-gia-hai.webp)

*Khối hoa nhỏ đang chắn đúng lối xuống cổng, mà bên phải nó còn ô trống đấy anh em.*

Nhìn bàn đầu: lối dưới lữ khách chỉ vướng một khối hoa nhỏ. Dạt nó sang phải, rồi đưa lữ khách xuống cổng, khớp với mức chuẩn 2 nước hiện trên màn. Giải trong mức chuẩn được thêm thưởng, mỗi nước thừa bị trừ một ít.

Ở bàn chật, đừng kéo lữ khách trước. Hãy hỏi nó cần hai ô trống nằm ở đâu để nhích được, rồi dồn ô trống tới đó. Hai ô trống đứng cạnh nhau đáng giá hơn nhiều so với hai ô nằm hai góc bàn.

### Xe Klotski 3D: mỗi xe chỉ chạy theo làn của nó

[Car Klotski 3D](game:car-klotski-3d) đổi khối giấy thành bãi xe sáu nhân sáu. Xe đỏ phải ra được cổng Exit, còn sedan, xe tải, xe buýt chỉ tiến lùi theo hướng đầu xe. Có tám bãi, mỗi bãi có bộ đếm nước và số par bên cạnh, cùng chỉ báo lối ra đang bị chặn hay đã thông.

![Bãi xe 3D màn đầu với xe đỏ bên trái và cổng Exit bên phải còn bị chặn](/images/blog/klotski-xe-3d-bai-do-loi-ra-bi-chan.webp)

*Chữ báo lối ra bị chặn nằm ngay trên bãi, anh em soi mấy chiếc quay dọc giữa xe đỏ và cổng.*

Cách nghĩ là truy chuỗi chặn. Xe nào đứng ngang đường xe đỏ? Muốn nó dịch được thì ai đang chặn đầu hoặc đuôi nó? Lần tới khi gặp một xe còn chỗ trống, đó là nước đầu tiên. Xe dài nên được giải phóng sớm vì chúng ít chỗ xoay.

Trên máy tính kéo xe bằng chuột, hoặc dùng Q và E chọn xe rồi bấm phím mũi tên. Điện thoại thì chạm và kéo dọc làn. Lần đầu cứ giải cho ra, lần sau chơi lại để ép xuống bằng par.

## Đi lòng vòng mãi, màn nhỏ khó vuốt và các chỗ hay vấp

Bí ở dòng game này thường do đi mà không có mục tiêu, cứ đẩy xem sao. Thuốc chữa là đặt một đích nhỏ cho mỗi vài nước, ví dụ dọn trống một ô hoặc đưa một thùng tới hàng của đích. Còn chuyện vuốt nhầm trên điện thoại thì có nút Undo đỡ.

### Hợp ai và ai nên bỏ qua

Hợp với anh em thích bài toán không giới hạn giờ, được ngồi nhìn bao lâu tùy ý. Không hợp người cần thấy tiến bộ liên tục, vì có màn nghĩ cả chục phút vẫn đứng yên. Ai ghét làm lại cũng nên cân nhắc, dù Undo đã đỡ được rất nhiều.

Trẻ nhỏ hiểu luật nhanh vì chỉ có đẩy và trượt. Khó là ở chỗ tính trước, người lớn có thể ngồi cùng và hỏi ngược: đẩy xong thì đứng đâu để đẩy tiếp? Game không có bạo lực, cái làm nản là bế tắc.

Người chơi đã cứng tay giải đố có thể thấy mấy màn đầu quá nhẹ. Cứ lướt qua, độ rối dồn nhiều về nửa sau.

### Vuốt trên điện thoại và bãi xe 3D trên máy cũ

Chơi một tay được cả ba, vì mọi thao tác là vuốt hoặc kéo. Cầm dọc cho bàn hiện to. Bãi xe 3D nặng hơn hai trò kia vì có đồ họa ba chiều, máy cũ thấy giật thì đóng bớt thẻ, hoặc chuyển sang sokoban. Mình không đo trên máy cụ thể nào.

Mạng chậm thì đợi hình hiện đủ hẳn mới bấm Chơi. Tắt tiếng ở sokoban bằng nút cùng tên, mê cung giấy có biểu tượng loa ở góc dưới, còn bãi xe thì mình không thấy nút loa trên ảnh, cần im cứ chỉnh âm lượng máy. Cần rời máy thì bấm tạm dừng, sokoban và bãi xe nhận thêm phím Esc.

### Mất tiến trình và quảng cáo

Cả ba chơi được mà không cần đăng ký. Đã leo tới mấy màn kho khó thì nên đăng nhập tài khoản miễn phí để giữ cấp và tiến trình. Quảng cáo trên trang có hiện giữa chừng thì đóng cho đúng rồi mới vuốt tiếp, vuốt vội là người trong kho đi thêm một bước ngoài ý muốn.

Lỡ tải lại trang khi đang giải dở thì nhiều khả năng phải đi lại màn đó. Vì vậy với màn dài, mình khuyên nhẩm vài nước mấu chốt trong đầu, lần sau dựng lại nhanh hơn nhiều.

## Năm mẹo đẩy và trượt cho bớt bế tắc

Tất cả xoay quanh việc nghĩ trước khi chạm và giữ đường lui. Anh em không cần tính hai mươi nước, chỉ cần biết nước này có khóa mất cái gì không. Năm thói quen dưới đây sửa đúng những lỗi làm ván chết nhiều nhất ở cả sokoban lẫn klotski.

- Đẩy thùng nào gần đích nhất trước vì dễ. Sửa bằng cách xét đích sâu nhất trước, thùng gần cửa để sau, khỏi phải đẩy ra đẩy vào để mở đường.
- Áp thùng vào tường rồi mới tìm đích. Trước cú đẩy, nhìn dọc bức tường xem có ô sáng không. Không có thì chọn hướng khác, ván sẽ còn sống.
- Bấm Restart ngay khi thấy sai. Thử Undo vài nước, thường chỗ sai chỉ cách đó một đoạn ngắn và phần đầu vẫn dùng được.
- Trong klotski, kéo đi kéo lại một khối mà không để ý. Đặt câu hỏi ô trống đang cần ở đâu, mỗi nước phải đưa ô trống tới gần đó.
- Ở bãi xe, chỉ nhìn xe chắn trực tiếp. Lần tiếp xem cái gì chặn chính chiếc đó, đi theo chuỗi tới xe còn nhúc nhích được rồi mới bắt đầu.

## Câu hỏi thường gặp khi giải game đẩy hộp

Mấy câu hay được hỏi là thùng vào góc có cứu được không, điều khiển thế nào, klotski khác sokoban ở đâu và chơi điện thoại ổn không. Trả lời gọn: góc trống thì chỉ có Undo, phím mũi tên hoặc vuốt, một bên đẩy một bên trượt, điện thoại chơi được.

### Thùng đã vào góc rồi có cách nào kéo ra không?

Không, sokoban không cho kéo. Nếu góc đó không phải ô đích thì coi như thùng đã chết. Bấm Undo để lùi về trước cú đẩy lỗi, máy tính thì nhấn Z. Lùi vẫn rối thì Restart, hoặc nhấn R, rồi đi lại với một hướng khác.

### Klotski và sokoban khác nhau chỗ nào?

Sokoban có một người phải đứng đúng phía mới đẩy được thùng, nên đường đi của người cũng quan trọng. Klotski thì anh em trượt thẳng khối vào ô trống, không cần người. Cái khó của klotski là thứ tự, của sokoban là thứ tự cộng với chỗ đứng.

### Điều khiển game đẩy hộp trên máy tính ra sao?

Sokoban cổ điển dùng phím mũi tên để đi và đẩy, Z hoàn tác, R chơi lại, Esc tạm dừng. Mê cung giấy thì kéo khối theo chiều ngang hoặc dọc. Bãi xe 3D kéo xe dọc làn, hoặc Q và E chọn xe rồi di chuyển bằng mũi tên.

### Số par trong bãi xe có bắt buộc đạt không?

Theo mô tả thì par là mức để anh em nhắm tới, giải được là đã xong bãi, giải gọn là thêm thử thách. Mê cung giấy cũng có mức chuẩn, trong mức được thưởng thêm. Lần đầu đừng ép mình, hiểu bãi rồi quay lại tối ưu vẫn kịp.

### Màn khó quá nên làm gì trước?

Nghỉ mắt một chút rồi nhìn lại từ đích. Xác định nước cuối cùng phải diễn ra thế nào, rồi hỏi nước trước đó. Cả ba game đều có Undo và chọn màn, nên cứ thử một thứ tự lạ. Sai cũng chỉ mất vài giây quay lại.

Đẩy hộp là trò mà lúc giải ra thấy mình khôn hẳn, còn lúc kẹt thì muốn úp máy xuống. Cả hai cảm giác đều đáng. Anh em muốn đổi sang kiểu xếp và gộp thì xem bài [ghép đồ, xếp 3, xếp khối](post:merge-match-block), thích suy luận thứ tự thì đọc [game rút chốt](post:pull-pin-guide), hoặc dạo qua mục [giải đố](category:puzzle). Nhớ chừa góc tường ra, mình khuyên thật.
