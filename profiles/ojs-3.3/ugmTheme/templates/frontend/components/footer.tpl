{**
 * plugins/themes/ugmTheme/templates/frontend/components/footer.tpl (override of lib/pkp footer.tpl, OJS 3.3.0.25: UGM footer, search.ugm.ac.id pattern)
 *
 * Copyright (c) 2014-2021 Simon Fraser University
 * Copyright (c) 2003-2021 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Common site frontend footer.
 *
 * @uses $isFullWidth bool Should this page be displayed without sidebars? This
 *       represents a page-level override, and doesn't indicate whether or not
 *       sidebars have been configured for thesite.
 *}

	</div><!-- pkp_structure_main -->

	{* Sidebars *}
	{if empty($isFullWidth)}
		{capture assign="sidebarCode"}{call_hook name="Templates::Common::Sidebar"}{/capture}
		{if $sidebarCode}
			<div class="pkp_structure_sidebar left" role="complementary" aria-label="{translate|escape key="common.navigation.sidebar"}">
				{$sidebarCode}
			</div><!-- pkp_sidebar.left -->
		{/if}
	{/if}
</div><!-- pkp_structure_content -->

<div class="pkp_structure_footer_wrapper" role="contentinfo">
	<a id="pkp_content_footer"></a>

	{* UGM: pola footer search.ugm.ac.id (identitas + kolom tautan UGM + bilah bawah), latar biru. Lambang tidak dipakai di web [brand/logo-usage.md] *}
	<div class="pkp_structure_footer ugm_footer_grid">
		<div>
			<a class="ugm_footer_logo" href="https://ugm.ac.id">
				<img src="{$ugmThemeUrl}/images/logo-horizontal-stackup-putih.svg" alt="Universitas Gadjah Mada" width="210" height="61" />
			</a>
			<p class="ugm_footer_unit">{if $currentContext}{$displayPageHeaderTitle|escape}{else}{$siteTitle|escape}{/if}</p>
			{if $pageFooter}
				<div class="pkp_footer_content">
					{$pageFooter}
				</div>
			{/if}
		</div>
		{foreach from=$ugmFooterKolom key=judul item=tautan}
			<div>
				<h2 class="ugm_footer_judul">{$judul|escape}</h2>
				<ul>
					{foreach from=$tautan key=label item=url}
						<li><a href="{$url|escape}">{$label|escape}</a></li>
					{/foreach}
				</ul>
			</div>
		{/foreach}
	</div>

	<div class="ugm_footer_bawah">
		<div class="pkp_structure_footer">
			<p>© {$smarty.now|date_format:"%Y"} Universitas Gadjah Mada</p>
			<ul>
				<li><a href="https://www.ugm.ac.id/en/policy">{translate key="plugins.themes.ugmTheme.footer.privasi"}</a></li>
				<li><a href="https://www.ugm.ac.id/en/contact">{translate key="plugins.themes.ugmTheme.footer.kontak"}</a></li>
			</ul>
			<div class="pkp_brand_footer" role="complementary">
				<a href="{url page="about" op="aboutThisPublishingSystem"}">
					<img alt="{translate key="about.aboutThisPublishingSystem"}" src="{$baseUrl}/{$brandImage}">
				</a>
			</div>
		</div>
	</div>
</div><!-- pkp_structure_footer_wrapper -->

</div><!-- pkp_structure_page -->

{load_script context="frontend"}

{call_hook name="Templates::Common::Footer::PageFooter"}
</body>
</html>
