=== Abilities Bridge ===
Contributors: joe12345campbell
Tags: ai, claude, openai, mcp, abilities
Requires at least: 6.2
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.4.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html


MCP server for WordPress. Connect Claude AI or OpenAI to execute WordPress Abilities with configurable permissions.

== Description ==

**Making Connections Possible** | Now with Claude Opus 5.5, Fable 5.2, Sonnet 5.5 and Haiku 5.5, OpenAI GPT-6.2 Sol, GPT-6.3 Astra and GPT-6 Luna, and durable background chat: long AI conversations survive page reloads, closed tabs, and slow hosts

Abilities Bridge connects AI to your WordPress site. Use the built-in admin chat, connect via MCP to Claude Desktop, or integrate with other MCP-compatible applications. Supports both Anthropic (Claude) and OpenAI models.

= Key Features =

* Admin chat interface for direct AI interaction
* Image attachments in chat — upload images or capture a browser-approved screenshot (can be disabled in settings)
* MCP server for Claude Desktop, ChatGPT, and other MCP clients
* Persistent memory storage across conversations
* Abilities execution with 7-gate permission controls
* Integrated Connected Plugins — discover and approve AI abilities that other plugins register, with per-ability permission controls
* Claude and OpenAI model support
* OAuth 2.0 authentication for MCP connections

= Four Ways to Connect =

1. **Built-in Chat - API Billing** - Uses the Anthropic or OpenAI API key stored on this site and is billed directly by that API provider
2. **Claude Account Connection** - Connect Claude Desktop through MCP and OAuth using your Claude account; it does not use the built-in chat's Anthropic API key
3. **ChatGPT Account Connection** - Connect ChatGPT developer mode through MCP and OAuth using your ChatGPT account; it does not use the built-in chat's OpenAI API key
4. **Other MCP Clients** - Connect Claude Code and compatible apps using the WordPress MCP credentials shown in setup

= Requirements =

* WordPress 6.2+, PHP 7.4+
* An Anthropic or OpenAI API key for the built-in chat, or the corresponding Claude/ChatGPT account for an MCP account connection
* HTTPS required for MCP OAuth 2.0 connections

== External Services ==

**This plugin connects to external API services.**

This plugin communicates with Anthropic's Claude API (https://api.anthropic.com) and/or OpenAI's API (https://api.openai.com) to provide AI functionality. Data is only sent when you actively use the chat interface or MCP tools. No background data collection or telemetry occurs.

Durable OpenAI chat jobs use Responses API background mode with response storage enabled so the plugin can poll and recover an answer after the browser closes. Under OpenAI's standard data controls, stored Responses application state is retained for at least 30 days. For OpenAI organizations approved for Zero Data Retention, OpenAI treats storage as disabled and temporarily stores background response data for roughly 10 minutes to support polling.

= Data Sent =

* Chat messages and prompts
* Memory contents
* Abilities execution requests and results

= Legal & Privacy =

* Anthropic Privacy Policy: https://www.anthropic.com/legal/privacy
* Anthropic Terms: https://www.anthropic.com/legal/consumer-terms
* OpenAI Privacy Policy: https://openai.com/policies/privacy-policy
* OpenAI Terms: https://openai.com/policies/terms-of-use
* Abilities Bridge Privacy Policy: https://aisystemadmin.com/privacy-policy
* Abilities Bridge Terms: https://aisystemadmin.com/terms-and-conditions/

By using this plugin, you acknowledge that data will be transmitted to your selected AI provider for processing.

== Installation ==

1. Upload the `abilities-bridge` folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu
3. Complete the welcome wizard to grant consent
4. For built-in chat, enter and save your Anthropic or OpenAI API key in Settings > Built-in Chat. The matching test button sends one short, billable request using the selected model. For an account connection, use Settings > Connect Claude or Connect ChatGPT

= MCP OAuth 2.0 Setup =

**Connect Claude to This Site - Claude Account:**

1. Go to Abilities Bridge > Settings > Connect Claude
2. Click "Generate New Claude Connection Credentials"
3. Save both Client ID and Client Secret
4. In Claude Desktop: Settings > Connectors > Add custom connector
5. Enter credentials and MCP endpoint URL from WordPress

**Connect ChatGPT to This Site - ChatGPT Account:**

1. Go to Abilities Bridge > Settings > Connect ChatGPT
2. Click "Generate New ChatGPT Connection Credentials"
3. Save both Client ID and Client Secret
4. In ChatGPT: Settings > Apps > Advanced Settings > Enable developer mode
5. Create app, add MCP endpoint URL, choose OAuth, and enter credentials

== Frequently Asked Questions ==

= Do I need an API key? =

For the built-in chat, yes - an Anthropic or OpenAI API key is required and API usage is billed to that provider account. Connecting Claude uses your Claude account instead and does not use the Anthropic API key. Connecting ChatGPT uses your ChatGPT account with developer mode and does not use the OpenAI API key.

= Where do I get an API key? =

* **Anthropic**: https://console.anthropic.com/
* **OpenAI**: https://platform.openai.com/

= Do I need the Abilities API? =

Yes. The Abilities API is the official WordPress API for AI. It comes standard with WordPress 6.9 and is also available as a plugin.

= Is this safe to use? =

All capabilities require explicit consent. Abilities use a 7-gate permission system with rate limits, risk levels, and admin approval. All actions are logged.

= What data is sent to external services? =

Chat messages, memory contents, and abilities execution requests are sent to your selected AI provider. Data is only sent when you actively use the plugin. No telemetry or usage statistics are collected.

= What is the Memory Tool? =

An optional feature that lets AI store persistent notes in the WordPress database across conversations. Limited to 1MB per entry, 50MB total. Enable in Settings > Memory.

= What are Abilities? =

AI-callable WordPress functions (creating posts, managing users, etc.) that must be individually authorized. Each ability is controlled by rate limits, risk levels, and approval requirements.

= What is Beacon Campaign Sender? =

Beacon Campaign Sender is a separate plugin that connects to Abilities Bridge as an Integrated Connected Plugin. When it is installed and active, it registers its tools with Abilities Bridge and they appear on the Integrations page. Approve them with one click to let AI agents use Beacon's tools, with the same per-ability permission controls as every other ability. Nothing is enabled until you approve it.

== Screenshots ==

1. Built-in Chat settings with API-billing labels, the current Claude and OpenAI models, and WP AI Client integration
2. Connect ChatGPT account setup with endpoint URL and 9-step connection guide
3. Connect Claude setup steps and the sign-in duration setting (1 hour to never expires)
4. Admin chat with model selection (Claude Opus 5), conversation management, and AI response
5. Authorize Ability form with 7-gate permission controls
6. Ability permissions list with core read-only abilities and authorized abilities

== Changelog ==

= 1.4.3 =
* New: Claude Opus 5.5 (new recommended default), Fable 5.2 (premium), Sonnet 5.5 (economical) and Haiku 5.5 (lowest cost)
* New: OpenAI GPT-6.2 Sol (new recommended default), GPT-6.3 Astra (premium), GPT-6 Luna (economical) and GPT-6.1 Terra
* Your saved model choice is never changed. Only users who never picked a model move to the new defaults, and both new defaults cost less than the old ones. Every older model stays selectable under "Previous generation"
* Fix: on Claude Fable 5.2 and the 5.5 models, a chat no longer fails when its earlier history changes (an edited system prompt, an older image replaced by a placeholder, or a changed ability list). The outdated reasoning is set aside and the chat continues
* Security: background chat workers never follow redirects, so the job token cannot be forwarded to another host, and they verify the site's TLS certificate wherever it can be verified (a confirmed result stays in force while the weekly recheck runs). Sites with self-signed certificates keep the WordPress default, and the WP-Cron backup still runs any job a failed request misses. Filter: `abilities_bridge_loopback_sslverify`
* New: the chat's model and provider choices are buttons instead of dropdowns. The three main models are shown, and the rest sit behind a "More models" link
* Fix: the notice shown after a Fable refusal now names the model that actually answered
* Developer: every model is now defined in one place (`Abilities_Bridge_Model_Catalog`); new filter `abilities_bridge_claude_reasoning_effort`

= 1.4.2 =
* Security: removed the REST cookie-authentication override that could let a cross-site request made in a logged-in administrator's browser reach any REST route without a nonce. The OAuth consent form now sends a standard wp_rest nonce and WordPress core handles cookie authentication. Thanks to Enrico Marcolini, Claudio Marchesini and Dottor Marc for the responsible disclosure. All users should update immediately.

= 1.4.1 =
* New: sign-in duration setting on the Connect Claude tab (applies to ChatGPT too) - choose 1 hour, 1 day, 30 days (default), 1 year, or never expires. Shortening the duration revokes existing access tokens immediately; refresh tokens now slide (extended on every refresh) and expired tokens are pruned daily. Filters: `abilities_bridge_access_token_lifetime`, `abilities_bridge_refresh_token_lifetime`
* New: Claude Fable 5.1 (Anthropic's most capable model) with the same one-time Opus 5 fallback after a safety refusal; Fable 5 moves to Legacy
* New: GPT-6 Astra (OpenAI's most capable model) with background-mode durable chats; GPT-5.6 Terra stays the recommended default
* Fix: the daily OAuth cleanup cron was never scheduled and only pruned a legacy key
* Improved: OpenAI durable chats now check for the finished answer after 2 seconds (ramping up to 30) instead of waiting a fixed 30 seconds, so short replies arrive in seconds
* Fix: durable chat workers died instantly on LiteSpeed hosts (Hostinger) because the server kills a request the moment its caller disconnects; the worker now finishes its HTTP response first (litespeed_finish_request / fastcgi_finish_request) and keeps running
* Fix: re-selecting the model or provider already in use showed "Invalid model" / "Invalid provider" in the chat instead of succeeding

= 1.4.0 =
* New: durable background chat. Sending a message now runs as a tracked background job on the server instead of one long browser request - slow answers always arrive. Reload the page or close the tab mid-generation and the chat reattaches; come back later and the finished answer is waiting in the conversation
* New: Stop is instant. Stopping a generation immediately frees the conversation so you can ask again right away; a step already running at the provider may still finish (and be billed) - its result is discarded, and the chat says so honestly
* New: live progress while the AI works ("Calling ability: ...", elapsed time), with an explicit run-in-foreground fallback for hosts where background processing is unavailable
* New: Claude 5 models - Opus 5 (recommended default for new users), Sonnet 5, and Fable 5, with previous models available under Legacy; every user's saved model choice is preserved
* New: OpenAI GPT-5.6 Terra (recommended default for new users), Sol (higher quality), and Luna (fastest and cheapest), using provider-native background mode for durable chats; previous OpenAI models remain available under Legacy and every user's saved choice is preserved
* New: if Fable 5's stricter safety system declines an ordinary request, an administrator-enabled setting retries the answer once on Opus 5 and discloses the substitution right in the chat; the setting defaults on and explains that the fallback is a second billable AI request
* Improved: Settings now clearly separate API-billed built-in chat keys from Claude and ChatGPT account connections; the ChatGPT connection diagnostic no longer asks for an unrelated OpenAI API key
* Improved: Built-in Chat now provides matching Anthropic and OpenAI connection-test buttons with selected-model feedback and a clear notice that each test sends one short, billable API request
* New: interrupted OpenAI generations are recovered - the plugin retrieves finished (already billed) results from OpenAI's servers after a worker or connection loss instead of abandoning them
* Improved: abilities that change data are never automatically re-run after a crash or interruption; the chat reports the uncertainty instead of risking a duplicate action
* Improved: gateway timeouts (HTTP 408/504/524) are no longer retried automatically - a retry could submit a second billed generation for an answer that may already exist
* Improved: Claude 5 models get a larger response budget automatically so their internal reasoning cannot truncate visible answers
* Security: OAuth redirect addresses are now validated as exact domain suffixes - look-alike domains (e.g. claude.ai.example.com) are rejected
* Security: the OAuth rate limiter no longer trusts spoofable forwarded-IP headers (sites behind a proxy can opt in via the abilities_bridge_trusted_proxy_header filter), and brute-force lockouts are scoped per client and address so an attacker can no longer lock a legitimate client out
* Fixed: API authentication and rate-limit errors from Claude now show their real message immediately instead of a generic "invalid response" retried four times
* Fixed: two administrators generating MCP credentials at the same time can no longer overwrite or discard each other's one-time secret (per-user storage)
* Fixed: two simultaneous OAuth sign-ins can no longer erase each other's in-flight state (the pending store is now serialized)
* Fixed: if the database cannot grant the OAuth pending-store lock, authorization now stops with a temporary retry message instead of writing without serialization and risking a lost sign-in
* Fixed: uninstalling on a multisite network now removes tables, options, attachments, and scheduled events from every site, not just the main one
* Fixed: uninstall validation now permits both durable chat-job tables to be removed instead of silently leaving them behind
* Fixed: uninstall now clears the correct daily-cleanup scheduled event
* Privacy: the readme now discloses background job metadata stored locally and OpenAI's server-side retention of background-mode responses

= 1.3.3 =
* Fixed the one-time display of newly generated MCP client credentials never appearing on sites with a broken or evicting external object cache (e.g. LiteSpeed/Redis/Memcached object caching). The pending credentials are now stored in the database instead of a transient, shown once, then deleted
* Fixed OAuth authorization failing with "Authorization request has expired or is invalid" on the same sites: in-flight authorization requests and consent tokens are now stored in the database instead of transients, so connecting Claude or ChatGPT works even when the host's object cache is broken, restarted, or evicting

= 1.3.2 =
* MCP discovery (initialize, tools/list, ping) now requires authentication for every client, the same as running a tool; the unauthenticated pre-OAuth discovery added in 1.3.1 has been removed. This fixes Claude custom connectors (which connect authenticate-first); ChatGPT connects the same way via OAuth
* Unauthenticated MCP requests now return an HTTP 401 with a WWW-Authenticate challenge so MCP clients reliably start the OAuth flow

= 1.3.1 =
* MCP discovery (initialize, tools/list, ping) is now available before OAuth so remote app builders such as ChatGPT Apps can discover actions and then authenticate; running a tool still requires authentication
* Ability names are now mapped to MCP-safe tool names and resolved back by lookup, fixing tool calls for abilities whose names contain underscores
* Chat now returns a useful summary of tool results when the AI provider completes a tool action but returns no final text, instead of getting stuck on a "response pending" message
* Simplified the floating chat bubble by removing the in-bubble provider and model selectors
* Replaced browser confirm/alert popups in the admin chat with inline messages and a two-click delete confirmation

= 1.3.0 =
* Added chat image attachments — upload images or capture a browser-approved screenshot in the main chat and floating bubble (JPEG/PNG/WebP, up to 3 per message)
* Added an "Enable image attachments" setting to turn the upload and screenshot feature on or off
* Added Claude Opus 4.8 support and relabeled Opus 4.7
* Context-usage warning now scales to the model's context window instead of firing at fixed token counts
* Private attachment storage with server-side validation and authenticated, ownership-checked serving; files are cleaned up on conversation delete and plugin uninstall
* Replaced hardcoded Connected Plugins detection with the documented abilities_bridge_plugin_integrations contract
* Added validation, safe per-callback discovery, disabled integration cards, profile-aware approvals, and partial approval messages
* Added cleanup notice for old beacon-send/* approvals from pre-release Beacon Send integrations
* Breaking change for private/pre-release partner integrations: providers must register themselves through the integration filter

= 1.2.1 =
* Added Claude Opus 4.7 model support (most intelligent option)
* Added GPT-5.5 model support (now the default OpenAI option)
* Added Connected Plugins admin page for discovering and approving Abilities Bridge integrations
* Added per-model guidance text in the chat bubble and dashboard
* Conversation lookup, delete, and restore are now scoped to the current user — admins can no longer access other admins' conversations by ID
* OAuth consent now uses request-bound, single-use consent tokens with 5-minute transients
* Memory tool path validator no longer accepts paths sharing the /memories prefix but living outside the namespace (e.g. /memoriesXYZ)
* Default OpenAI model updated from GPT-5.4 to GPT-5.5

= 1.2.0 =
* Added WP AI Client credential integration for shared API keys via WordPress Connectors
* Added WP AI Client integration test page
* Added separate settings flows for Anthropic MCP and OpenAI ChatGPT MCP
* Added direct OpenAI ChatGPT MCP flow from built-in WordPress MCP endpoint
* Added floating chat bubble for administrators
* MCP OAuth client storage is now profile-aware
* MCP tools/list now filters visible tools using authenticated permissions
* OpenAI chat integration migrated to the Responses API

= 1.1.1 =
* Added GPT-5.4 model support
* Updated default OpenAI model to GPT-5.4

= 1.1.0 =
* Added OpenAI as an alternative AI provider
* Added Learn More tab with overview video and resources
* Updated Pro Features tab with Concierge Service and Site Abilities Plugin

= 1.0.0 =
* Initial release
* MCP server for WordPress Abilities execution
* Memory tool with database storage
* OAuth 2.0 authentication
* Admin chat interface

== Privacy & Security ==

= Data Transmission =

This plugin sends data to Anthropic's API (https://api.anthropic.com) or OpenAI's API (https://api.openai.com) when you interact with the AI. This includes chat messages, memory contents, and abilities execution requests. You control what data is sent - the AI only accesses data when you use it.

= Security =

* Permission controls with explicit consent for all write capabilities
* 7-gate ability authorization system
* Isolated memory storage with size limits (50MB total)
* Full activity logging and audit trails
* OAuth tokens encrypted with AES-256-CBC
* MCP access requires authentication for every method, including discovery (initialize, tools/list, ping); unauthenticated requests receive an HTTP 401 OAuth challenge
* All admin actions protected with nonce verification and capability checks

= Data Retention =

Conversations and logs are stored in your WordPress database until manually deleted. Background chat jobs also store status, timing, provider/model, tool-checkpoint, and error metadata; terminal job metadata is automatically removed after 30 days. Durable OpenAI jobs enable Responses API storage for polling and recovery; OpenAI normally retains that application state for at least 30 days, while approved Zero Data Retention organizations use temporary background storage instead. Refer to your provider's privacy policy and account data controls for current retention practices.

= No Telemetry =

This plugin does NOT send usage statistics, telemetry, or analytics to the plugin developer.

== Support ==

For support, visit https://aisystemadmin.com

== License ==

This plugin is licensed under the GPL v2 or later.
