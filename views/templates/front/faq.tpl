{extends file='page.tpl'}

{block name='page_title'}
    {if $ldfaq_current_category}
        {l s='FAQ' d='Modules.Ldfaq.Shop'} - {$ldfaq_current_category.name}
    {else}
        {l s='Frequently Asked Questions' d='Modules.Ldfaq.Shop'}
    {/if}
{/block}

{block name='page_content'}
    <div class="ldfaq-page">

        {* Category navigation *}
        {if $ldfaq_categories|@count > 0}
            <nav class="ldfaq-categories">
                <ul class="nav nav-pills">
                    <li class="nav-item">
                        <a class="nav-link {if !$ldfaq_current_category}active{/if}"
                           href="{$ldfaq_index_url|escape:'html':'UTF-8'}">
                            {l s='All' d='Modules.Ldfaq.Shop'}
                        </a>
                    </li>
                    {foreach from=$ldfaq_categories item=cat}
                        <li class="nav-item">
                            <a class="nav-link {if $ldfaq_current_category && $ldfaq_current_category.id_ldfaq_category == $cat.id_ldfaq_category}active{/if}"
                               href="{url entity='module' name='ldfaq' controller='faq' params=['category' => $cat.link_rewrite]}">
                                {$cat.name|escape:'html':'UTF-8'}
                            </a>
                        </li>
                    {/foreach}
                </ul>
            </nav>
        {/if}

        {* FAQ list *}
        {if $ldfaq_faqs|@count > 0}
            <div class="ldfaq-list accordion" id="ldfaq-accordion">
                {foreach from=$ldfaq_faqs item=faq name=faqs}
                    <div class="card ldfaq-item">
                        <div class="card-header" id="ldfaq-head-{$faq.id_ldfaq_faq}">
                            <h2 class="mb-0">
                                <button class="btn btn-link btn-block text-left collapsed"
                                        type="button"
                                        data-toggle="collapse"
                                        data-target="#ldfaq-body-{$faq.id_ldfaq_faq}"
                                        aria-expanded="false"
                                        aria-controls="ldfaq-body-{$faq.id_ldfaq_faq}">
                                    {$faq.question|escape:'html':'UTF-8'}
                                </button>
                            </h2>
                        </div>
                        <div id="ldfaq-body-{$faq.id_ldfaq_faq}"
                             class="collapse"
                             aria-labelledby="ldfaq-head-{$faq.id_ldfaq_faq}"
                             data-parent="#ldfaq-accordion">
                            <div class="card-body ldfaq-answer">
                                {$faq.answer nofilter}
                            </div>
                        </div>
                    </div>
                {/foreach}
            </div>
        {else}
            <div class="alert alert-info">
                {l s='No questions are available yet.' d='Modules.Ldfaq.Shop'}
            </div>
        {/if}

    </div>
{/block}
