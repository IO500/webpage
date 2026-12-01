<?php $this->assign('title', 'Submission Rules'); ?>

<div class="content">
    <h2>The IO500 Foundation Steering Committee Rules - Version 2.0</h2>

    <h3>Submission Rules for the Research and Production Lists</h3>

    <p>
        These rules are meant to fulfill the
        <?php echo $this->Html->link(
            __('Mission of the IO500'),
            ['controller' => 'Pages', 'action' => 'display', 'about'],
            ['class' => 'link']
        ); ?>,
        and all submissions are evaluated based on that mission. If a
        submission meets the rules as written but does not help fulfill the
        mission of the IO500, the rules may require updating and the submission
        will be rejected.
    </p>

    <p>
        In addition, the goal of the IO500 is not only to showcase the
        performance of large storage systems, but also to foster storage system
        development and innovation that helps end users. To this end, any
        "workarounds" in a storage system or execution scripts (e.g., the
        <span class="code">find</span> command) that improve the score but are
        unlikely to improve real-world, general application performance will
        not be allowed.
    </p>

    <p>
        Please send any requests for changes to these rules or clarifying questions to
        <a href="mailto:committee@io500.org" class="link">committee@io500.org</a> or on
        <a href="https://join.slack.com/t/io500workspace/shared_invite/zt-hv1i5svr-Yj8HR_wRzEy1bK2s2JX20w" class="link">Slack</a>.
    </p>

    <p>
        The following rules should ensure a fair comparison of the IO500 results between systems and configurations. They serve to reduce mistakes and improve accuracy.
    </p>

    <h4>Benchmark Config/Updates and Submission</h4>

    <ol>
        <li>
            Submissions are made using the latest version of the IO500
            application in GitHub and all binaries should be built according
            to the instructions in
            <?php echo $this->Html->link(__('Running'),
                [ 'controller' => 'pages', 'action' => 'display',
                  'benchmark',
                  '#' => 'running'
                ], [ 'class' => 'link' ]);
             ?>.
        </li>
        <li>
            There can be no edits made to the benchmark source code including used programs
            such as <span class="code">IOR</span> or <span class="code">mdtest</span>.
            The only changes allowed are to
            parameters in the <span class="code">.ini</span> configuration file, allowed build variables in
            <span class="code">prepare.sh</span>, and commands to launch the job or configure the storage system in
            <span class="code">io500.sh</span>.
            An exception to this rule is possible for submitters who
            have a legitimate reason by contacting the
            committee via <a href="mailto:committee@io500.org" class="link">committee@io500.org</a>.
        </li>
        <li>
            Submitting the results must be done in accordance with the instructions on
            our <?php echo $this->Html->link(
                __('submission page'),
                ['controller' => 'pages', 'action' => 'display', 'benchmark'],
                ['class' => 'link']
            ); ?>. Please verify the correctness of your submission before you submit it.
        </li>
        <li>
            The stonewall timer (<span class="code">stonewall-time = 300</span>) must be set to at least 300 seconds to ensure all
            mandatory create/write phases execute for at least 300 seconds.
        </li>
        <li>
            You must run all phases of the benchmark on a single storage system without interruption.
        </li>
        <li>
            Only submissions using at least 10 physical client nodes are
            eligible to win IO500 awards and at least one benchmark process
            must run on each client.
            <ul>
                <li>
                    We accept results on fewer nodes for documentation
                    purposes but they cannot be awarded.
                </li>
                <li>
                    Virtual machines can be used but the above rule must be
                    followed. More than one virtual machine can be run on
                    each physical node.
                </li>
                <li>
                    For the 10 node lists, there must be exactly 10 physical client nodes and at least one benchmark process must run on each node.
                </li>
                <li>
                    The only exception to this rule is the <span class="code">find</span> phase,
                    which may optionally use fewer nodes/processes.
                </li>
            </ul>
        </li>
        <li>
            Submissions received after the posted deadline for a list may
            be accepted, at the discretion of the committee, upon request to
            <a href="mailto:committee@io500.org" class="link">committee@io500.org</a>.
            In the case where a late submission would be the winner in any
            category, then a key consideration for acceptance is ensuring
            there is enough time before publication of the final list.  Any
            submission not accepted for the current list would be
            automatically submitted for the following list.
        </li>
    </ol>

    <h4>Storage System Config/Tuning/Implementation</h4>

    <ol start="8">
        <li>
            Read-after-write semantics: The system must be able to correctly
            read freshly written data from a different client node after the
            close operation on the writer has been completed.
        </li>
        <li>
            The file names for the <span class="code">mdtest</span> and <span class="code">IOR</span> output files may not be pre-created.
        </li>
        <li>
            There is no limitation on the number of storage nodes, the storage
            servers may optionally be co-located on the client nodes.
        </li>
        <li>
            All data must be written to persistent storage within the measured
            time for the individual benchmark, e.g. if a file system caches
            data, it must ensure that data is persistently stored before
            acknowledging the close. Persistent storage is a storage layer
            that survives a permanent power outage of the entire data center.
        </li>
        <li>
            Data and metadata must be written in its entirety and not reduced based
            on its contents. The goal of the IO500
            is to provide dataset independent performance results, and techniques
            such as deduplication, compression, and other lossless and lossy techniques
            would bias performance as the
            IO500 benchmark uses partially predictable content that is not
            representative of existing workloads in the real world.
        </li>
        <li>
            Each of the four main phases (<span class="code">IOR</span> easy and hard, <span class="code">mdtest</span> easy and
            hard) has a directory which can be precreated and tuned (e.g.
            using tools such as "<span class="code">lfs setstripe</span>" or
            "<span class="code">beegfs-ctl</span>"). However, additional
            subdirectories within these directories cannot be precreated.
        </li>
    </ol>

    <h4>Find Phase</h4>

    <ol start="14">
        <li>
            The <span class="code">find</span> phase is defined by the following <?php echo $this->Html->link(
                __('specification'),
                ['controller' => 'pages', 'action' => 'display', 'rules-find'],
                ['class' => 'link']
            ); ?>.
        </li>
        <li>
            An optional find tool named
            <a href="https://github.com/VI4IO/pfind" class="link">pfind</a>
            is provided that implements the <span class="code">find</span> specification above and
            may be utilized in submissions.
            If a tool other than <span class="code">pfind</span> is used for the <span class="code">find</span> phase,
            then it must:
            <ul>
                <li>
                    implement the same <span class="code">find</span> specification as defined above
                </li>
                <li>
                    include the source code (or a link to publicly available source code) and build/run documentation in the submission, which will be made public
                </li>
            </ul>
        </li>
    </ol>

    <h3>Reproducibility Score</h3>

    <p>
        The IO500 committee will assign a <?php echo $this->Html->link('reproducibility score', ['controller' => 'pages', 'action' => 'display', 'the-lists', '#' => 'reproducibility-scores'], [ 'class' => 'link' ]); ?>
        per submission. This will impact a submission as follows:
    </p>

    <ul>
        <li>
            <strong>Undefined/Limited Score</strong> - Lowest levels of reproducibility. The IO500 committee will work with submitters to try and gather more information and raise the score, but if additional information is not received the submission may be rejected.
        </li>
        <li>
            <strong>Proprietary/Fully Reproducible Score</strong> - Eligible for IO500. Entries with a 'Proprietary' score are eligible for the Research List and entries with a 'Fully Reproducible' score are eligible for the Production List (if they also meet the other requirements for the Production List).
        </li>
    </ul>

    <h3>Additional Eligibility Rules for the Production List</h3>

    <p>
        Each submission will only be on one of the Research or Production Lists. The following additional requirements must be satisfied to be eligible for the Production List.
    </p>

    <ul>
        <li>
            Submission meets the definition of a "Production System" as defined in the <?php echo $this->Html->link('Production List description', ['controller' => 'pages', 'action' => 'display', 'the-lists', '#' => 'production-list'], [ 'class' => 'link' ]); ?>
        </li>
        <li>
            Submission achieves the highest 'reproducibility score' as defined in the <?php echo $this->Html->link('Reproducibility description', ['controller' => 'pages', 'action' => 'display', 'the-lists', '#' => 'reproducibility-scores'], [ 'class' => 'link' ]); ?>
        </li>
        <li>
            No 'single point of failure'
        </li>
    </ul>

    <p>
        The IO500 steering committee has final say on whether a submission meets the above requirements.
    </p>

    <p>
        All information, including fault tolerance mechanisms, will be listed prominently on the IO500 list so it is clear to everyone what tradeoffs are employed to achieve the published score.  Further, multiple submissions with different fault-tolerance/reliability mechanisms may be submitted and published in order to demonstrate the capabilities of a submission along different dimensions (although we may limit the total number that can be on a list).
    </p>

    <p>
        For further details, please see both the <a href="/files/io500-reproducibility-proposal.pdf" class="link">IO500 Reproducibility Proposal</a> and <a href="/files/io500-list-split-proposal.pdf" class="link">List Split Proposal</a>.
    </p>

    <h3>Further Information</h3>

    <ul>
        <li>
            Please also refer to the <a href="https://github.com/IO500/io500/blob/main/README.md" class="link">README</a> documents in the GitHub repo.
        </li>
        <li>
            Please read the <a href="https://github.com/IO500/io500/blob/main/CHANGELOG.md" class="link">CHANGELOG.md</a> file for the new changes on the IO500 benchmark.
        </li>
    </ul>
</div>
