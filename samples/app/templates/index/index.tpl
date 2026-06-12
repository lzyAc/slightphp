<!doctype html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="SlightPHP 是一个轻量、可扩展的 PHP 敏捷开发框架，核心保持小巧，能力通过插件组合。">
<title>SlightPHP - 小核心，实用插件</title>
<link href="assets/css/style.css" media="all" rel="stylesheet" type="text/css">
</head>
<body>
<header class="site-header">
	<a class="brand" href="/" aria-label="SlightPHP 首页">
		<span class="brand-mark">SP</span>
		<span>SlightPHP</span>
	</a>
	<nav class="nav-links" aria-label="主导航">
		<a href="#docs">框架说明</a>
		<a href="#examples">示例</a>
		<a href="#plugins">插件</a>
		<a href="#roadmap">升级路线</a>
		<a href="https://github.com/hetao29/slightphp" target="_blank" rel="noreferrer">GitHub</a>
	</nav>
</header>

<main>
	<section class="hero">
		<div class="hero-copy">
			<p class="eyebrow">轻量 PHP 框架 · 核心与插件分离</p>
			<h1>一个小巧的 PHP 核心，加上实用的插件体系</h1>
			<p class="lead">SlightPHP 将请求路由到 app、page、entry，再把模板、数据库、缓存、JSON、验证码、缩略图等能力交给插件扩展。核心保持简单，项目按需组合。</p>
			<div class="hero-actions">
				<a class="button button-primary" href="#examples">运行示例</a>
				<a class="button button-secondary" href="#roadmap">查看升级路线</a>
			</div>
		</div>

		<div class="flow-panel" aria-label="请求到响应流程">
			<div class="flow-title">Request -> Response Flow</div>
			<div class="flow-steps">
				<div class="flow-card">
					<strong>1. Request</strong>
					<span>GET</span>
					<code>/photos/view/42</code>
					<b class="flow-badge">HTTP</b>
				</div>
				<div class="flow-arrow">-></div>
				<div class="flow-card blue">
					<strong>2. Router</strong>
					<span>Route matched</span>
					<code>app/page/entry</code>
					<b class="flow-badge">MAP</b>
				</div>
				<div class="flow-arrow">-></div>
				<div class="flow-card amber">
					<strong>3. Page Class</strong>
					<span>实例化页面类</span>
					<code>pageEntry()</code>
					<b class="flow-badge">PHP</b>
				</div>
				<div class="flow-arrow">-></div>
				<div class="flow-card amber">
					<strong>4. Plugins</strong>
					<span>模板 / DB / Cache</span>
					<code>按需加载</code>
					<b class="flow-badge">EXT</b>
				</div>
				<div class="flow-arrow">-></div>
				<div class="flow-card green">
					<strong>5. Response</strong>
					<span>200 OK</span>
					<code>HTML / JSON</code>
					<b class="flow-badge">OK</b>
				</div>
			</div>
			<div class="return-line">响应返回给客户端</div>
		</div>
	</section>

	<section class="split-section" id="docs">
		<div>
			<h2>一次路由，变成一次类调用</h2>
			<div class="code-window">
				<div class="code-bar">samples/www/index.php</div>
				<pre><code>require_once "global.php";

SlightPHP::setAppDir(ROOT_APP);
SlightPHP::setDefaultZone("index");
SlightPHP::setDefaultPage("main");
SlightPHP::setDefaultEntry("entry");
SlightPHP::setSplitFlag("-_.");

SlightPHP::run();</code></pre>
			</div>
		</div>
		<div>
			<h2>快速路由示例</h2>
			<table class="route-table">
				<thead>
					<tr>
						<th>URL</th>
						<th>映射到</th>
						<th>说明</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td><a href="photos" target="_blank">/photos</a></td>
						<td>photos/main.page.php</td>
						<td>默认入口</td>
					</tr>
					<tr>
						<td><a href="user.profile.edit" target="_blank">/user.profile.edit</a></td>
						<td>user/profile.page.php</td>
						<td>点号路由</td>
					</tr>
					<tr>
						<td><a href="index.json" target="_blank">/index.json</a></td>
						<td>index/json.page.php</td>
						<td>JSON 响应</td>
					</tr>
					<tr>
						<td><a href="index.thumbnail" target="_blank">/index.thumbnail</a></td>
						<td>index/thumbnail.page.php</td>
						<td>图片处理</td>
					</tr>
				</tbody>
			</table>
			<a class="text-link" href="#examples">查看更多可运行示例 -></a>
		</div>
	</section>

	<section class="work-section">
		<div class="section-heading">
			<h2>SlightPHP 如何工作</h2>
			<p>框架的核心路径很短：解析 URL、定位应用目录、调用 PageEntry、插件参与生命周期。</p>
		</div>
		<div class="work-grid">
			<article class="work-item">
				<span class="step-number">1</span>
				<h3>URL 解析</h3>
				<div class="mini-window">/photos/view/42</div>
				<p>根据 splitFlag 把请求切成 zone、page、entry 和后续参数，支持短路由和别名。</p>
			</article>
			<article class="work-item">
				<span class="step-number">2</span>
				<h3>AppDir 映射</h3>
				<div class="folder-tree">app/<br>├─ photos/<br>└─ index/</div>
				<p>第一个片段选择业务目录，页面文件按约定映射到 <code>*.page.php</code>。</p>
			</article>
			<article class="work-item">
				<span class="step-number">3</span>
				<h3>PageEntry 执行</h3>
				<div class="mini-code">class main_page<br>pageEntry($inPath)</div>
				<p>框架实例化页面类并调用入口方法，额外路径片段作为参数传入。</p>
			</article>
			<article class="work-item">
				<span class="step-number">4</span>
				<h3>插件集成</h3>
				<div class="plugin-stack">
					<span>STpl</span><span>SDb</span><span>SCache</span>
				</div>
				<p>模板、数据库、缓存、Redis、JSON 等能力独立于核心，按需接入。</p>
			</article>
		</div>
	</section>

	<section class="demo-section" id="examples">
		<div class="section-heading compact">
			<h2>启动一个 Demo 应用</h2>
			<p>这些示例来自当前仓库的 samples，可以直接在本地运行和查看。</p>
		</div>
		<div class="demo-list">
			<a href="photos" target="_blank">
				<span class="demo-icon">IMG</span>
				<strong>照片</strong>
				<span>相册、图片与基础页面布局</span>
				<em>运行 -></em>
			</a>
			<a href="user" target="_blank">
				<span class="demo-icon">USR</span>
				<strong>用户</strong>
				<span>登录、资料页和用户模块路由</span>
				<em>运行 -></em>
			</a>
			<a href="index.json" target="_blank">
				<span class="demo-icon">API</span>
				<strong>JSON</strong>
				<span>接口响应与数据结构输出</span>
				<em>运行 -></em>
			</a>
			<a href="index.thumbnail" target="_blank">
				<span class="demo-icon">PIC</span>
				<strong>缩略图</strong>
				<span>图片缩放和缓存处理</span>
				<em>运行 -></em>
			</a>
			<a href="index.language" target="_blank">
				<span class="demo-icon">I18N</span>
				<strong>多语言</strong>
				<span>语言包与动态文案切换</span>
				<em>运行 -></em>
			</a>
		</div>
	</section>

	<section class="plugin-section" id="plugins">
		<div class="section-heading">
			<h2>插件让核心保持小</h2>
			<p>旧框架的价值在于边界清晰：核心只做分发，功能沉到插件。升级时应保留这个优点。</p>
		</div>
		<div class="plugin-grid">
			<div><strong>SRoute</strong><span>路由、别名、短 URL</span></div>
			<div><strong>STpl</strong><span>模板渲染、编译缓存</span></div>
			<div><strong>SDb</strong><span>PDO / MySQL / 读写分离</span></div>
			<div><strong>SCache</strong><span>文件、Memcache、TTL</span></div>
			<div><strong>SRedis</strong><span>Redis 连接与缓存</span></div>
			<div><strong>SJson</strong><span>JSON 编码与接口输出</span></div>
			<div><strong>SError</strong><span>错误展示与调试信息</span></div>
			<div><strong>SThumbnail</strong><span>图片缩略图处理</span></div>
		</div>
	</section>

	<section class="roadmap-section" id="roadmap">
		<div class="section-heading">
			<h2>需要跟上时代的升级点</h2>
			<p>目标不是把 SlightPHP 变成另一个 Laravel，而是在保留小核心的前提下补齐现代 PHP 工程能力。</p>
		</div>
		<div class="roadmap-grid">
			<article>
				<h3><span class="roadmap-icon">RT</span> Runtime</h3>
				<ul>
					<li>完整支持 PHP 8.2+，清理 deprecated 用法</li>
					<li>增加类型声明、返回类型和只读属性</li>
					<li>区分开发、测试、生产环境配置</li>
				</ul>
			</article>
			<article>
				<h3><span class="roadmap-icon">HTTP</span> HTTP Layer</h3>
				<ul>
					<li>兼容 PSR-7 Request / Response</li>
					<li>引入 PSR-15 Middleware</li>
					<li>统一 Header、Cookie、Content-Type 处理</li>
				</ul>
			</article>
			<article>
				<h3><span class="roadmap-icon">PKG</span> Package Architecture</h3>
				<ul>
					<li>Composer-first 包结构</li>
					<li>PSR-4 自动加载替代自定义 autoload</li>
					<li>核心与插件拆成可独立发布的包</li>
				</ul>
			</article>
			<article>
				<h3><span class="roadmap-icon">DX</span> Developer Experience</h3>
				<ul>
					<li>内置 make serve / CLI scaffold</li>
					<li>现代错误页、调试栏和日志上下文</li>
					<li>IDE helper、静态分析和代码风格</li>
				</ul>
			</article>
			<article>
				<h3><span class="roadmap-icon">DB</span> Database / Cache</h3>
				<ul>
					<li>PDO 连接管理和连接池策略</li>
					<li>可选 Query Builder，不强绑 ORM</li>
					<li>按 PSR-16 抽象 Cache 接口</li>
				</ul>
			</article>
			<article>
				<h3><span class="roadmap-icon">SEC</span> Security</h3>
				<ul>
					<li>CSRF、限流、安全 Header 中间件</li>
					<li>输入校验和输出转义默认策略</li>
					<li>密码哈希、Session 安全和依赖审计</li>
				</ul>
			</article>
			<article>
				<h3><span class="roadmap-icon">CI</span> Testing / CI</h3>
				<ul>
					<li>PHPUnit 测试套件和 fixtures</li>
					<li>GitHub Actions 自动 lint / test</li>
					<li>兼容性矩阵覆盖 PHP 多版本</li>
				</ul>
			</article>
			<article>
				<h3><span class="roadmap-icon">ASY</span> Async / Services</h3>
				<ul>
					<li>队列、事件、后台任务抽象</li>
					<li>Workerman / Swoole 一等支持</li>
					<li>PSR-3 日志、Metrics、Trace 接入</li>
				</ul>
			</article>
		</div>
		<div class="roadmap-callout">
			<div>
				<span class="callout-icon">UP</span>
				<strong>SlightPHP 仍然可以保持小而实用。</strong>
				<span>现代化重点是补工程化能力，不牺牲它原有的简单模型。</span>
			</div>
			<a class="button button-secondary" href="https://github.com/hetao29/slightphp" target="_blank" rel="noreferrer">查看源码</a>
		</div>
	</section>
</main>

<footer class="site-footer">
	<div class="footer-brand">
		<a class="brand" href="/">
			<span class="brand-mark">SP</span>
			<span>SlightPHP</span>
		</a>
		<p>一个小巧的 PHP 核心，加上实用插件。</p>
	</div>
	<div>
		<strong>资源</strong>
		<a href="#docs">框架说明</a>
		<a href="#examples">示例</a>
		<a href="#plugins">插件</a>
		<a href="#roadmap">升级路线</a>
	</div>
	<div>
		<strong>社区</strong>
		<a href="https://github.com/hetao29/slightphp" target="_blank" rel="noreferrer">GitHub</a>
		<a href="https://github.com/hetao29/slightphp/issues" target="_blank" rel="noreferrer">Issues</a>
		<a href="https://github.com/hetao29/slightphp/tree/master/wiki" target="_blank" rel="noreferrer">Wiki</a>
	</div>
	<div>
		<strong>本地运行</strong>
		<span>make run</span>
		<span>make start</span>
		<span>http://127.0.0.1:8000</span>
	</div>
</footer>
</body>
</html>
