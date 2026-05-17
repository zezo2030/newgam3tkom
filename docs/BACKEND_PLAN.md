# خطة الخادم الخلفي (Backend)

## 1. الهدف

بناء خادم خلفي يوفّر API لتخزين وإدارة بيانات المنصة (المسارات، التصنيفات،
الألعاب، الأسئلة، المستخدمين، النقاط، لوحة المتصدّرين)، ودعم المصادقة، وخدمة كل
من الموقع العام ولوحة التحكم.

> حاليًا لا يوجد خادم خلفي إطلاقًا — كل البيانات ثابتة داخل `index.html`.

## 2. التقنيات المقترحة

- **بيئة التشغيل:** Node.js + Express (أو NestJS لمشروع أكبر وأكثر تنظيمًا).
- **قاعدة البيانات:** PostgreSQL (علائقية، مناسبة للعلاقات بين المسارات
  والتصنيفات والألعاب) — أو MongoDB إذا فُضّل المرونة.
- **ORM:** Prisma (مع PostgreSQL).
- **المصادقة:** JWT للوصول + Refresh Tokens، تشفير كلمات المرور بـ bcrypt.
- **التخزين المؤقت:** Redis للوحة المتصدّرين والنشاط الحيّ.
- **الاستضافة:** أي مزوّد (Railway / Render / VPS) + خدمة قاعدة بيانات مُدارة.

## 3. نموذج البيانات (Schema)

مستخلص من بنية `dynamicRoutes` في النموذج الأولي:

```
Route (المسار)
  id, slug, label, mark/emoji, brandColors {a,b,c}
  title, intro, popular[], steps[]

Category (التصنيف)
  id, routeId → Route
  icon, name, colorFrom, colorTo, badge, playersLabel

Game (اللعبة/العنصر)
  id, categoryId → Category
  title, icon, points, type (quiz | timed | pvp | tournament)

Question (السؤال)
  id, gameId → Game
  text, options[], correctAnswer, points, timeLimit

User (المستخدم)
  id, name, email, passwordHash, avatar
  totalPoints, role (player | admin)

UserProgress (تقدّم المستخدم)
  id, userId, gameId, score, completedAt, streakCount

Activity (النشاط الحيّ)
  id, userId, type, refId, createdAt

Tournament / Season (البطولات والمواسم)
  id, name, startsAt, endsAt, status
```

## 4. واجهات الـ API

### عامة (للموقع)
```
GET    /api/routes                       قائمة المسارات
GET    /api/routes/:slug                 تفاصيل مسار
GET    /api/routes/:slug/categories      تصنيفات مسار
GET    /api/categories/:id/games         ألعاب تصنيف
GET    /api/games/:id                    تفاصيل لعبة + أسئلتها
POST   /api/games/:id/submit             إرسال إجابات واحتساب النتيجة
GET    /api/leaderboard                  لوحة المتصدّرين
GET    /api/activity/live                النشاط الحيّ
```

### المصادقة
```
POST   /api/auth/signup
POST   /api/auth/login
POST   /api/auth/refresh
POST   /api/auth/logout
GET    /api/me                           بيانات المستخدم الحالي
GET    /api/me/progress                  تقدّم المستخدم ونقاطه
```

### إدارية (للوحة التحكم — تتطلب دور admin)
```
POST|PUT|DELETE  /api/admin/routes
POST|PUT|DELETE  /api/admin/categories
POST|PUT|DELETE  /api/admin/games
POST|PUT|DELETE  /api/admin/questions
GET              /api/admin/users
GET              /api/admin/stats
```

## 5. منطق العمل الرئيسي

- **احتساب النقاط:** عند `submit` تُقارن الإجابات، تُجمع النقاط، يُسجّل التقدّم
  في `UserProgress` ويُحدّث `totalPoints`.
- **السلاسل (Streaks):** زيادة العدّاد عند الإكمال المتتالي، وتصفيره عند
  الانقطاع.
- **لوحة المتصدّرين:** تُحسب من `totalPoints`، تُخزّن مؤقتًا في Redis وتُحدّث
  دوريًا.
- **النشاط الحيّ:** آخر N أحداث، يفضّل بثّها عبر WebSocket لاحقًا.

## 6. الأمان

- التحقق من المدخلات (validation) على كل نقطة نهاية.
- تحديد معدّل الطلبات (rate limiting) خاصة على المصادقة و`submit`.
- صلاحيات قائمة على الأدوار (RBAC) لفصل الإداري عن العام.
- CORS مضبوط لنطاقات الموقع ولوحة التحكم فقط.
- عدم إرسال الإجابات الصحيحة ضمن `GET /api/games/:id` (تُتحقّق في الخادم فقط).
- متغيّرات البيئة للأسرار، HTTPS إلزامي.

## 7. خطوات التنفيذ

1. إعداد المشروع (Express/NestJS) وهيكل المجلدات.
2. تصميم وتطبيق مخطّط قاعدة البيانات عبر Prisma + الترحيلات (migrations).
3. **سكربت بذر (seed):** استخراج `dynamicRoutes` من `index.html` وتحويله إلى
   صفوف في قاعدة البيانات.
4. بناء المصادقة (signup/login/JWT).
5. بناء نقاط النهاية العامة (routes/categories/games).
6. بناء منطق `submit` والنقاط والتقدّم.
7. بناء نقاط النهاية الإدارية.
8. إضافة لوحة المتصدّرين والنشاط الحيّ والتخزين المؤقت.
9. توثيق الـ API (Swagger/OpenAPI) واختبارات تكامل.

## 8. مهمة الترحيل الأهم

كتابة سكربت يقرأ الثابت `dynamicRoutes` من النموذج الأولي ويملأ جداول
`Route`/`Category`/`Game`، لأنه يحتوي بالفعل على المحتوى الكامل للمنصة
(6 مسارات وتصنيفاتها وألعابها ونقاطها).

## 9. المخاطر

- تصميم مخطّط مرن يستوعب أنواع الألعاب المختلفة (timed, pvp, tournament).
- وضع "لاعب ضد لاعب" يحتاج بنية فورية (WebSocket) — يُؤجَّل لمرحلة لاحقة.
- ضمان دقّة احتساب النقاط ومنع التلاعب من جهة العميل.
