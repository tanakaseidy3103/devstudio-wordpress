/**
 * Render the demo project/article images from HTML mockups (Playwright).
 *
 *   node tools/demo-content/render-images.js
 *
 * The images are abstract UI illustrations drawn with HTML/CSS in the
 * DevStudio palette — no stock photos, no AI-generated images, no
 * screenshots of real products. Output: images/{name}.jpg, 1600×1000.
 */
const path = require('node:path');
const { chromium } = require(require.resolve('@playwright/test', {
	paths: [path.join(__dirname, '../../wp-content/themes/devstudio')],
}));

const OUT = path.join(__dirname, 'images');

const base = `
	* { box-sizing: border-box; margin: 0; }
	body { width: 1600px; height: 1000px; font-family: "Hiragino Sans", "Yu Gothic UI", "Noto Sans JP", "Meiryo", sans-serif;
		background: #0b0d17; color: #f5f7ff; overflow: hidden; position: relative; }
	.glow { position: absolute; inset: 0; background:
		radial-gradient(50% 60% at var(--gx, 85%) 15%, color-mix(in srgb, var(--accent) 38%, transparent), transparent 70%),
		radial-gradient(40% 50% at 10% 95%, rgb(62 224 245 / 18%), transparent 70%); }
	.frame { position: absolute; background: #151827; border: 2px solid #3b4160; border-radius: 28px; overflow: hidden;
		box-shadow: 0 40px 100px -20px rgb(0 0 0 / 70%); }
	.bar { display: flex; gap: 10px; padding: 20px 26px; border-bottom: 2px solid #2a2f47; }
	.bar span { width: 16px; height: 16px; border-radius: 50%; background: #3b4160; }
	.line { height: 16px; border-radius: 8px; background: #1e2235; }
	.accent { background: linear-gradient(90deg, #7c5cff, #3ee0f5); }
	.label { font-size: 30px; font-weight: 700; letter-spacing: .02em; }
	.muted { color: #a9aecb; }
`;

/** One mockup per demo image: [file, accent color, body HTML]. */
const IMAGES = [
	['corporate-site', '#7c5cff', `
		<div class="frame" style="inset: 110px 150px -40px">
			<div class="bar"><span></span><span></span><span></span></div>
			<div style="padding: 70px 80px">
				<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:90px">
					<div class="label">山桜工務店</div>
					<div style="display:flex;gap:40px" class="muted"><span>施工事例</span><span>家づくり</span><span>会社案内</span></div>
				</div>
				<div style="font-size:64px;font-weight:800;line-height:1.35;margin-bottom:40px">木の家と、<br>長く暮らす。</div>
				<div class="line" style="width:520px;margin-bottom:18px"></div><div class="line" style="width:420px;margin-bottom:56px"></div>
				<div class="accent" style="width:260px;height:72px;border-radius:40px"></div>
			</div>
		</div>`],
	['reservation-dashboard', '#3ee0f5', `
		<div class="frame" style="inset: 90px 110px -40px">
			<div class="bar"><span></span><span></span><span></span></div>
			<div style="display:grid;grid-template-columns:260px 1fr;gap:40px;padding:40px">
				<div style="display:grid;gap:22px;align-content:start">
					<div class="accent" style="height:56px;border-radius:14px"></div>
					<div class="line"></div><div class="line"></div><div class="line" style="width:70%"></div><div class="line"></div>
				</div>
				<div>
					<div class="label" style="margin-bottom:30px">予約状況</div>
					<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-bottom:30px">
						${['本日の予約', '空き枠', 'キャンセル'].map((t) => `<div style="background:#10121f;border:2px solid #2a2f47;border-radius:18px;padding:24px"><div class="muted" style="font-size:22px;margin-bottom:14px">${t}</div><div class="line accent" style="width:60%;height:22px"></div></div>`).join('')}
					</div>
					<div style="display:flex;align-items:flex-end;gap:26px;height:380px;background:#10121f;border:2px solid #2a2f47;border-radius:18px;padding:34px">
						${[40, 65, 52, 80, 58, 92, 74, 60, 85].map((h) => `<div style="flex:1;height:${h}%;border-radius:8px;background:linear-gradient(180deg,#3ee0f5,rgb(124 92 255 / 70%))"></div>`).join('')}
					</div>
				</div>
			</div>
		</div>`],
	['learning-platform', '#9b7bff', `
		<div class="frame" style="inset: 100px 130px -40px">
			<div class="bar"><span></span><span></span><span></span></div>
			<div style="padding:50px 60px">
				<div class="label" style="margin-bottom:36px">オンライン講座</div>
				<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:30px">
					${['はじめてのWeb制作', 'デザインの基礎', 'データ活用入門'].map((t, i) => `<div style="background:#10121f;border:2px solid #2a2f47;border-radius:20px;overflow:hidden"><div style="height:200px;background:linear-gradient(135deg,${['#7c5cff', '#3ee0f5', '#9b7bff'][i]},#151827)"></div><div style="padding:24px"><div style="font-size:26px;font-weight:700;margin-bottom:16px">${t}</div><div class="line" style="margin-bottom:12px"></div><div style="height:10px;border-radius:5px;background:#2a2f47"><div class="accent" style="height:100%;width:${[72, 40, 88][i]}%;border-radius:5px"></div></div></div></div>`).join('')}
				</div>
			</div>
		</div>`],
	['faq-assistant', '#7c5cff', `
		<div class="frame" style="inset: 110px 330px -40px">
			<div class="bar"><span></span><span></span><span></span></div>
			<div style="padding:50px;display:grid;gap:30px">
				<div class="label">社内FAQアシスタント</div>
				<div style="justify-self:end;max-width:640px;background:#1e2235;border-radius:24px 24px 6px 24px;padding:26px 30px;font-size:26px">経費精算の締め日はいつですか？</div>
				<div style="max-width:760px;background:#10121f;border:2px solid #3b4160;border-radius:24px 24px 24px 6px;padding:30px;font-size:26px;line-height:1.7">毎月25日です。<span class="muted">（就業規則 第12条・経理FAQより）</span><div class="line" style="margin-top:20px;width:70%"></div></div>
				<div style="display:flex;gap:16px;align-items:center;border:2px solid #3b4160;border-radius:40px;padding:18px 26px"><div class="line" style="flex:1"></div><div class="accent" style="width:56px;height:56px;border-radius:50%"></div></div>
			</div>
		</div>`],
	['restaurant-sites', '#3ee0f5', `
		${[0, 1, 2].map((i) => `<div class="frame" style="top:${140 + i * 40}px;left:${160 + i * 440}px;width:420px;height:820px;border-radius:44px">
			<div style="height:300px;background:linear-gradient(160deg,${['#7c5cff', '#3ee0f5', '#9b7bff'][i]},#151827)"></div>
			<div style="padding:34px"><div style="font-size:32px;font-weight:800;margin-bottom:18px">${['渋谷店', '横浜店', '大宮店'][i]}</div>
			<div class="line" style="margin-bottom:14px"></div><div class="line" style="width:70%;margin-bottom:40px"></div>
			<div class="accent" style="height:64px;border-radius:32px"></div></div></div>`).join('')}`],
	['recruitment-site', '#9b7bff', `
		<div class="frame" style="inset: 110px 150px -40px">
			<div class="bar"><span></span><span></span><span></span></div>
			<div style="display:grid;grid-template-columns:1.1fr 1fr;gap:60px;padding:80px">
				<div>
					<div class="muted" style="font-size:26px;margin-bottom:24px">採用情報 2026</div>
					<div style="font-size:60px;font-weight:800;line-height:1.35;margin-bottom:40px">つくる仕事を、<br>一緒に。</div>
					<div class="accent" style="width:280px;height:72px;border-radius:40px"></div>
				</div>
				<div style="display:grid;gap:22px">
					${['エンジニア', 'デザイナー', 'ディレクター'].map((t) => `<div style="display:flex;justify-content:space-between;align-items:center;background:#10121f;border:2px solid #2a2f47;border-radius:20px;padding:30px;font-size:28px;font-weight:700">${t}<span class="muted">→</span></div>`).join('')}
				</div>
			</div>
		</div>`],
	['devstudio-site', '#7c5cff', `
		<div class="frame" style="inset: 110px 150px -40px">
			<div class="bar"><span></span><span></span><span></span></div>
			<div style="padding:70px 80px">
				<div style="display:flex;align-items:center;gap:18px;margin-bottom:80px"><div class="accent" style="width:56px;height:56px;border-radius:16px"></div><div class="label" style="font-size:36px">DevStudio</div></div>
				<div style="font-size:64px;font-weight:800;line-height:1.35;margin-bottom:40px">ビジネスを<span style="background:linear-gradient(90deg,#7c5cff,#3ee0f5);-webkit-background-clip:text;color:transparent">前に進める</span>、<br>Webサイトとシステムを。</div>
				<div style="display:flex;gap:24px"><div class="accent" style="width:240px;height:72px;border-radius:40px"></div><div style="width:200px;height:72px;border-radius:40px;border:2px solid #3b4160"></div></div>
			</div>
		</div>`],
	['article-typography', '#7c5cff', `<div style="position:absolute;inset:0;display:grid;place-items:center"><div style="font-size:300px;font-weight:800;letter-spacing:.05em;background:linear-gradient(90deg,#7c5cff,#3ee0f5);-webkit-background-clip:text;color:transparent">あ Aa</div></div>`],
	['article-custom-post-type', '#3ee0f5', `<div style="position:absolute;inset:150px 220px;display:grid;grid-template-columns:repeat(3,1fr);gap:40px">${[0, 1, 2, 3, 4, 5].map((i) => `<div style="background:#151827;border:2px solid ${i === 0 ? '#7c5cff' : '#3b4160'};border-radius:26px;padding:30px"><div style="height:120px;border-radius:14px;margin-bottom:24px;background:linear-gradient(135deg,${i % 2 ? '#3ee0f5' : '#7c5cff'},#151827)"></div><div class="line" style="margin-bottom:12px"></div><div class="line" style="width:60%"></div></div>`).join('')}</div>`],
	['article-e2e-testing', '#3ee0f5', `<div class="frame" style="inset:150px 260px;padding:50px;font-family:Consolas,monospace;font-size:30px;line-height:2">${['ok  listing ordering', 'ok  filter without JS', 'ok  filter with JS', 'ok  mobile menu focus trap', 'ok  admin create → delete'].map((t) => `<div><span style="color:#34d399">✓</span> <span class="muted">${t}</span></div>`).join('')}<div style="margin-top:20px;color:#34d399">all tests passed</div></div>`],
];

(async () => {
	const browser = await chromium.launch();
	const page = await browser.newPage({ viewport: { width: 1600, height: 1000 } });

	for (const [name, accent, body] of IMAGES) {
		await page.setContent(`<!doctype html><html lang="ja"><head><meta charset="utf-8"><style>${base}</style></head>
			<body style="--accent:${accent}"><div class="glow"></div>${body}</body></html>`);
		await page.screenshot({ path: path.join(OUT, `${name}.jpg`), type: 'jpeg', quality: 82 });
		console.log(`${name}.jpg`);
	}

	await browser.close();
})();
